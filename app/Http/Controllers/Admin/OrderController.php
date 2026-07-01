<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('user')
            ->filter($request->only(['search', 'status', 'payment_method', 'date_from', 'date_to', 'trash']))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function export(Request $request)
    {
        $orders = Order::with(['user', 'shippingMethod'])
            ->filter($request->only(['search', 'status', 'payment_method', 'date_from', 'date_to', 'trash']))
            ->latest()
            ->get();

        $filename = "orders_export_" . date('Ymd_His') . ".csv";
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($orders) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");
            
            fputcsv($file, ['ID', 'Mã đơn', 'Khách hàng', 'SĐT', 'Tổng tiền', 'Trạng thái', 'Thanh toán', 'Ngày đặt']);

            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->id,
                    $order->order_code,
                    $order->shipping_name,
                    $order->shipping_phone,
                    $order->total_amount,
                    $order->status,
                    $order->payment_method,
                    $order->created_at->format('d/m/Y H:i')
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function show(Order $order)
    {
        $order->load(['items.book', 'user', 'payment', 'shippingMethod']);
        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled,returned',
            'payment_status' => 'nullable|in:pending,completed,failed,refunded'
        ]);

        $oldStatus = $order->status;
        $newStatus = $request->status;

        $order->update(['status' => $newStatus]);

        // Xử lý hoàn/trừ tồn kho khi đổi trạng thái đơn hàng
        if ($oldStatus !== $newStatus) {
            $inactiveStatuses = ['cancelled', 'returned'];
            $wasInactive = in_array($oldStatus, $inactiveStatuses);
            $isNowInactive = in_array($newStatus, $inactiveStatuses);

            if (!$wasInactive && $isNowInactive) {
                // Hoàn lại số lượng tồn kho (Active -> Inactive)
                foreach ($order->items as $item) {
                    $book = \App\Models\Book::find($item->book_id);
                    if ($book) {
                        $book->increment('stock_quantity', $item->quantity);
                    }
                }
            } elseif ($wasInactive && !$isNowInactive) {
                // Trừ số lượng tồn kho (Inactive -> Active)
                foreach ($order->items as $item) {
                    $book = \App\Models\Book::find($item->book_id);
                    if ($book) {
                        $newStock = max(0, $book->stock_quantity - $item->quantity);
                        $book->update(['stock_quantity' => $newStock]);
                    }
                }
            }
        }

        // Cập nhật trạng thái thanh toán
        if ($request->has('payment_status')) {
            $payment = $order->payment;
            if (!$payment) {
                \App\Models\Payment::create([
                    'order_id' => $order->id,
                    'amount' => $order->total_amount,
                    'payment_status' => $request->payment_status,
                    'payment_date' => $request->payment_status === 'completed' ? now() : null,
                ]);
            } else {
                $payment->update([
                    'payment_status' => $request->payment_status,
                    'payment_date' => ($request->payment_status === 'completed' && !$payment->payment_date) ? now() : $payment->payment_date,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Đã cập nhật trạng thái đơn hàng và thanh toán!');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Đã chuyển đơn hàng vào thùng rác!');
    }

    public function restore($id)
    {
        $order = Order::withTrashed()->findOrFail($id);
        $order->restore();
        return redirect()->route('admin.orders.index')->with('success', 'Đã khôi phục đơn hàng!');
    }

    public function forceDelete($id)
    {
        $order = Order::withTrashed()->findOrFail($id);
        $order->forceDelete();
        return redirect()->route('admin.orders.index', ['trash' => 'only'])->with('success', 'Đã xóa vĩnh viễn đơn hàng!');
    }

    public function bulkAction(Request $request)
    {
        $ids = $request->ids;
        $action = $request->action;

        if (!$ids || !$action) {
            return back()->with('error', 'Vui lòng chọn ít nhất một mục.');
        }

        switch ($action) {
            case 'delete':
                \App\Models\Order::whereIn('id', $ids)->delete();
                $message = 'Đã chuyển ' . count($ids) . ' đơn hàng vào thùng rác.';
                break;
            case 'restore':
                \App\Models\Order::withTrashed()->whereIn('id', $ids)->restore();
                $message = 'Đã khôi phục ' . count($ids) . ' đơn hàng.';
                break;
            case 'force_delete':
                \App\Models\Order::withTrashed()->whereIn('id', $ids)->forceDelete();
                $message = 'Đã xóa vĩnh viễn ' . count($ids) . ' đơn hàng.';
                break;
            default:
                return back()->with('error', 'Hành động không hợp lệ.');
        }

        return back()->with('success', $message);
    }
}
