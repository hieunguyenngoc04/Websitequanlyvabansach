<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ShippingMethod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng của bạn đang trống!');
        }

        // Kiểm tra tồn kho và trạng thái hoạt động của sách
        $adjusted = false;
        $messages = [];
        foreach ($cart as $book_id => $item) {
            $book = Book::find($book_id);
            if (!$book || !$book->is_active) {
                unset($cart[$book_id]);
                $adjusted = true;
                $messages[] = "Sách '" . ($item['title'] ?? 'Sách đã chọn') . "' hiện không còn bán.";
            } elseif ($book->stock_quantity <= 0) {
                unset($cart[$book_id]);
                $adjusted = true;
                $messages[] = "Sách '" . $book->title . "' đã hết hàng.";
            } elseif ($item['quantity'] > $book->stock_quantity) {
                $cart[$book_id]['quantity'] = $book->stock_quantity;
                $adjusted = true;
                $messages[] = "Sách '" . $book->title . "' đã được điều chỉnh số lượng về mức tồn kho tối đa là " . $book->stock_quantity . " cuốn.";
            }
        }

        if ($adjusted) {
            session()->put('cart', $cart);
            $error_msg = implode(' ', $messages);
            return redirect()->route('cart.index')->with('error', $error_msg);
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $discount = 0;
        $coupon = session()->get('coupon');
        if ($coupon) {
            if ($coupon['discount_type'] == 'percent') {
                $discount = ($total * $coupon['discount_value']) / 100;
                if ($coupon['max_discount_amount']) {
                    $discount = min($discount, $coupon['max_discount_amount']);
                }
            } else {
                $discount = $coupon['discount_value'];
            }
        }

        $finalTotal = max(0, $total - $discount);
        $shippingMethods = ShippingMethod::all();
        
        // Free shipping for orders over 500k or FREESHIP coupon
        $isFreeShipping = ($total >= 500000) || ($coupon && strtoupper($coupon['code']) === 'FREESHIP');
        if ($isFreeShipping) {
            foreach ($shippingMethods as $method) {
                $method->cost = 0;
            }
        }
        
        return view('client.checkout.index', compact('cart', 'total', 'discount', 'finalTotal', 'coupon', 'shippingMethods', 'isFreeShipping'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_phone' => 'required|digits:10',
            'shipping_address' => 'required|string',
            'payment_method' => 'required|in:COD,VNPay,MoMo,BankTransfer',
            'shipping_method_id' => 'required|exists:shipping_methods,id',
        ], [
            'shipping_phone.required' => 'Vui lòng nhập số điện thoại.',
            'shipping_phone.digits' => 'Số điện thoại phải gồm đúng 10 chữ số.',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng của bạn đang trống!');
        }

        // Kiểm tra tồn kho và trạng thái hoạt động của sách
        $adjusted = false;
        $messages = [];
        foreach ($cart as $book_id => $item) {
            $book = Book::find($book_id);
            if (!$book || !$book->is_active) {
                unset($cart[$book_id]);
                $adjusted = true;
                $messages[] = "Sách '" . ($item['title'] ?? 'Sách đã chọn') . "' hiện không còn bán.";
            } elseif ($book->stock_quantity <= 0) {
                unset($cart[$book_id]);
                $adjusted = true;
                $messages[] = "Sách '" . $book->title . "' đã hết hàng.";
            } elseif ($item['quantity'] > $book->stock_quantity) {
                $cart[$book_id]['quantity'] = $book->stock_quantity;
                $adjusted = true;
                $messages[] = "Sách '" . $book->title . "' đã được điều chỉnh số lượng về mức tồn kho tối đa là " . $book->stock_quantity . " cuốn.";
            }
        }

        if ($adjusted) {
            session()->put('cart', $cart);
            $error_msg = implode(' ', $messages);
            return redirect()->route('cart.index')->with('error', $error_msg);
        }

        $sub_total = 0;
        foreach ($cart as $item) {
            $sub_total += $item['price'] * $item['quantity'];
        }

        $discount = 0;
        $coupon = session()->get('coupon');
        if ($coupon) {
            if ($coupon['discount_type'] == 'percent') {
                $discount = ($sub_total * $coupon['discount_value']) / 100;
                if ($coupon['max_discount_amount']) {
                    $discount = min($discount, $coupon['max_discount_amount']);
                }
            } else {
                $discount = $coupon['discount_value'];
            }
        }

        $shippingMethod = ShippingMethod::find($request->shipping_method_id);
        $shipping_fee = (($sub_total >= 500000) || ($coupon && strtoupper($coupon['code']) === 'FREESHIP')) ? 0 : ($shippingMethod->cost ?? 0);
        $total_amount = max(0, $sub_total - $discount) + $shipping_fee;

        try {
            DB::beginTransaction();

            $order = Order::create([
                'user_id' => auth()->id(),
                'shipping_method_id' => $request->shipping_method_id,
                'order_code' => 'ORD-' . strtoupper(Str::random(10)),
                'sub_total' => $sub_total,
                'shipping_fee' => $shipping_fee,
                'discount_amount' => $discount,
                'total_amount' => $total_amount,
                'status' => 'pending',
                'payment_method' => $request->payment_method,
                'shipping_name' => $request->shipping_name,
                'shipping_phone' => $request->shipping_phone,
                'shipping_address' => $request->shipping_address,
                'order_note' => $request->order_note,
            ]);

            foreach ($cart as $book_id => $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'book_id' => $book_id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                    'total_price' => $item['price'] * $item['quantity'],
                ]);

                // Cập nhật tồn kho (không để âm)
                $book = Book::find($book_id);
                if ($book) {
                    $new_stock = max(0, $book->stock_quantity - $item['quantity']);
                    $book->update(['stock_quantity' => $new_stock]);
                }
            }

            DB::commit();

            if ($request->payment_method === 'VNPay') {
                return $this->redirectToVnpay($order);
            }

            // Xóa giỏ hàng và coupon
            session()->forget(['cart', 'coupon']);

            return redirect()->route('checkout.success', $order->order_code)->with('success', 'Đơn hàng của bạn đã được đặt thành công!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Đã xảy ra lỗi khi xử lý đơn hàng: ' . $e->getMessage());
        }
    }

    private function redirectToVnpay(Order $order)
    {
        $tmnCode = 'YQA98Q8W';
        $hashSecret = 'G3S771Y67RMYPYIOT2HBCFEHUVJ98ACH';
        $vnpUrl = 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html';
        $returnUrl = route('vnpay.return');

        $inputData = [
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => $tmnCode,
            "vnp_Amount" => (int)($order->total_amount * 100),
            "vnp_Command" => "pay",
            "vnp_CreateDate" => now()->format('YmdHis'),
            "vnp_CurrCode" => "VND",
            "vnp_IpAddr" => request()->ip(),
            "vnp_Locale" => "vn",
            "vnp_OrderInfo" => "Thanh toan don hang #" . $order->id,
            "vnp_OrderType" => "billpayment",
            "vnp_ReturnUrl" => $returnUrl,
            "vnp_TxnRef" => (string)$order->id,
        ];

        ksort($inputData);

        $query = "";
        $i = 0;
        $hashdata = "";

        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . "=" . urlencode($value) . '&';
        }

        $vnpSecureHash = hash_hmac('sha512', $hashdata, $hashSecret);
        $paymentUrl = $vnpUrl . "?" . $query . "vnp_SecureHash=" . $vnpSecureHash;

        return redirect($paymentUrl);
    }

    public function vnpayReturn(Request $request)
    {
        $hashSecret = 'G3S771Y67RMYPYIOT2HBCFEHUVJ98ACH';

        $vnpData = $request->all();
        $secureHash = $vnpData['vnp_SecureHash'] ?? null;

        unset($vnpData['vnp_SecureHash'], $vnpData['vnp_SecureHashType']);

        ksort($vnpData);

        $i = 0;
        $hashdata = "";
        foreach ($vnpData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
        }

        $checkHash = hash_hmac('sha512', $hashdata, $hashSecret);

        if (!$secureHash || $checkHash !== $secureHash) {
            return redirect()->route('cart.index')->with('error', 'Sai chữ ký VNPAY');
        }

        $orderId = $request->get('vnp_TxnRef');
        $responseCode = $request->get('vnp_ResponseCode');

        $order = Order::with('items')->find($orderId);
        if (!$order) {
            return redirect()->route('cart.index')->with('error', 'Không tìm thấy đơn hàng');
        }

        if ($responseCode === '00') {
            // Lưu thông tin thanh toán vào bảng payments
            \App\Models\Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'transaction_code' => $request->get('vnp_TransactionNo'),
                    'amount' => $order->total_amount,
                    'payment_status' => 'completed',
                    'payment_date' => now(),
                    'response_json' => $request->all()
                ]
            );

            $order->status = 'pending';
            $order->save();

            // Xóa giỏ hàng và coupon
            session()->forget(['cart', 'coupon']);

            return redirect()->route('checkout.success', $order->order_code)->with('success', 'Thanh toán VNPay thành công!');
        }

        // Thất bại hoặc hủy
        \App\Models\Payment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'transaction_code' => $request->get('vnp_TransactionNo'),
                'amount' => $order->total_amount,
                'payment_status' => 'failed',
                'payment_date' => now(),
                'response_json' => $request->all()
            ]
        );

        $order->status = 'cancelled';
        $order->save();

        // Hoàn lại số lượng tồn kho
        foreach ($order->items as $item) {
            $book = Book::find($item->book_id);
            if ($book) {
                $book->increment('stock_quantity', $item->quantity);
            }
        }

        return redirect()->route('cart.index')->with('error', 'Thanh toán VNPay thất bại hoặc bị hủy!');
    }

    public function success($order_code)
    {
        $order = Order::with('items.book')->where('order_code', $order_code)->firstOrFail();
        return view('client.checkout.success', compact('order'));
    }
}