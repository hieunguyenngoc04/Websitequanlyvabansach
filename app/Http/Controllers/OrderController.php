<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function trackingForm()
    {
        return view('client.orders.tracking');
    }

    public function track(Request $request)
    {
        $request->validate([
            'order_code' => 'required|string|max:50',
            'phone' => 'required|string|max:20',
        ]);

        $order = Order::with('items.book')
            ->where('order_code', $request->order_code)
            ->where('shipping_phone', $request->phone)
            ->first();

        if (!$order) {
            return redirect()->back()->with('error', 'Không tìm thấy đơn hàng với thông tin đã cung cấp. Vui lòng kiểm tra lại mã đơn hàng hoặc số điện thoại.');
        }

        return view('client.orders.tracking_result', compact('order'));
    }

    public function index(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $query = Order::where('user_id', auth()->id());

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_code', 'like', '%' . $search . '%')
                  ->orWhere('shipping_name', 'like', '%' . $search . '%')
                  ->orWhere('shipping_phone', 'like', '%' . $search . '%');
            });
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $orders = $query->orderBy('created_at', 'desc')
            ->paginate(5)
            ->withQueryString();

        return view('client.orders.index', compact('orders'));
    }

    public function show($order_code)
    {
        $order = Order::with('items.book')
            ->where('order_code', $order_code)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('client.orders.show', compact('order'));
    }

    public function cancel($order_code)
    {
        $order = Order::with('items')
            ->where('order_code', $order_code)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($order->status !== 'pending') {
            return redirect()->back()->with('error', 'Đơn hàng không thể hủy ở trạng thái hiện tại.');
        }

        try {
            DB::beginTransaction();

            $order->status = 'cancelled';
            $order->save();

            // Hoàn lại số lượng tồn kho
            foreach ($order->items as $item) {
                $book = \App\Models\Book::find($item->book_id);
                if ($book) {
                    $book->increment('stock_quantity', $item->quantity);
                }
            }

            // Nếu thanh toán qua VNPay đã thành công (payment_status là completed), đổi trạng thái thanh toán thành refunded
            if (strtoupper($order->payment_method) === 'VNPAY') {
                $payment = \App\Models\Payment::where('order_id', $order->id)->first();
                if ($payment && $payment->payment_status === 'completed') {
                    $payment->payment_status = 'refunded';
                    $payment->save();
                }
            }

            DB::commit();

            return redirect()->back()->with('success', 'Hủy đơn hàng thành công.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Đã xảy ra lỗi khi hủy đơn hàng: ' . $e->getMessage());
        }
    }
}
