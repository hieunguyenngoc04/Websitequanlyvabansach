<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        
        foreach ($cart as $id => &$item) {
            $book = \App\Models\Book::with('author', 'publisher')->find($id);
            if ($book) {
                $item['author'] = $book->author ? $book->author->name : 'Chưa cập nhật';
                $item['publisher'] = $book->publisher ? $book->publisher->name : 'Chưa cập nhật';
                $item['stock_quantity'] = $book->stock_quantity;
                $item['is_active'] = $book->is_active;
            } else {
                $item['author'] = 'Chưa cập nhật';
                $item['publisher'] = 'Chưa cập nhật';
                $item['stock_quantity'] = 0;
                $item['is_active'] = false;
            }
        }
        unset($item);

        $total = 0;
        foreach($cart as $item) {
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
        
        return view('client.cart.index', compact('cart', 'total', 'discount', 'finalTotal', 'coupon'));
    }

    public function applyCoupon(Request $request)
    {
        $code = $request->code;
        $promotion = \App\Models\Promotion::where('code', $code)
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('start_date')->orWhereDate('start_date', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('end_date')->orWhereDate('end_date', '>=', now());
            })
            ->first();

        if (!$promotion) {
            return redirect()->back()->with('error', 'Mã giảm giá không hợp lệ hoặc đã hết hạn.');
        }

        $cart = session()->get('cart', []);
        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        if ($promotion->min_order_value && $total < $promotion->min_order_value) {
            return redirect()->back()->with('error', 'Đơn hàng tối thiểu để sử dụng mã này là ' . number_format($promotion->min_order_value) . 'đ');
        }

        session()->put('coupon', [
            'id' => $promotion->id,
            'code' => $promotion->code,
            'discount_type' => $promotion->discount_type,
            'discount_value' => $promotion->discount_value,
            'max_discount_amount' => $promotion->max_discount_amount
        ]);

        return redirect()->back()->with('success', 'Đã áp dụng mã giảm giá thành công!');
    }

    public function removeCoupon()
    {
        session()->forget('coupon');
        return redirect()->back()->with('success', 'Đã xóa mã giảm giá.');
    }

    public function add(Request $request)
    {
        $book = \App\Models\Book::findOrFail($request->book_id);
        $cart = session()->get('cart', []);

        if (!$book->is_active) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sách này hiện không còn bán!'
                ]);
            }
            return redirect()->back()->with('error', 'Sách này hiện không còn bán!');
        }

        if ($book->stock_quantity <= 0) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sách này đã tạm hết hàng!'
                ]);
            }
            return redirect()->back()->with('error', 'Sách này đã tạm hết hàng!');
        }

        $requestedQuantity = (int)($request->quantity ?? 1);
        if ($requestedQuantity < 1) {
            $requestedQuantity = 1;
        }

        $currentQuantity = isset($cart[$book->id]) ? (int)$cart[$book->id]['quantity'] : 0;
        if ($currentQuantity + $requestedQuantity > $book->stock_quantity) {
            $maxAddable = $book->stock_quantity - $currentQuantity;
            if ($maxAddable <= 0) {
                $msg = 'Bạn đã có tối đa số lượng sách có thể mua trong giỏ hàng (' . $book->stock_quantity . ' cuốn)!';
            } else {
                $msg = 'Số lượng yêu cầu vượt quá số lượng trong kho. Bạn chỉ có thể thêm tối đa ' . $maxAddable . ' cuốn nữa!';
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $msg
                ]);
            }
            return redirect()->back()->with('error', $msg);
        }

        if(isset($cart[$book->id])) {
            $cart[$book->id]['quantity'] += $requestedQuantity;
        } else {
            $cart[$book->id] = [
                "title" => $book->title,
                "quantity" => $requestedQuantity,
                "price" => $book->selling_price,
                "cover_image" => $book->cover_image,
                "slug" => $book->slug
            ];
        }

        session()->put('cart', $cart);

        if($request->ajax()) {
            return response()->json([
                'success' => true,
                'cart_count' => array_sum(array_column($cart, 'quantity')),
                'message' => 'Đã thêm sách vào giỏ hàng!',
                'mini_cart_html' => view('components.mini-cart', compact('cart'))->render()
            ]);
        }

        return redirect()->back()->with('success', 'Đã thêm sách vào giỏ hàng!');
    }

    public function update(Request $request)
    {
        if($request->id && $request->quantity){
            $book = \App\Models\Book::find($request->id);
            if (!$book || !$book->is_active) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Sách này hiện không còn bán!'
                    ]);
                }
                return response()->json(['message' => 'Sách này hiện không còn bán!'], 400);
            }

            $requestedQty = (int)$request->quantity;
            if ($requestedQty < 1) {
                $requestedQty = 1;
            }

            if ($requestedQty > $book->stock_quantity) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Số lượng trong kho không đủ (chỉ còn ' . $book->stock_quantity . ' cuốn)!'
                    ]);
                }
                return response()->json(['message' => 'Số lượng trong kho không đủ!'], 400);
            }

            $cart = session()->get('cart');
            $cart[$request->id]["quantity"] = $requestedQty;
            session()->put('cart', $cart);
            
            $total = array_sum(array_map(function($item) { return $item['price'] * $item['quantity']; }, $cart));
            
            if($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'cart_count' => array_sum(array_column($cart, 'quantity')),
                    'total' => $total,
                    'total_formatted' => number_format($total),
                    'cart' => $cart,
                    'mini_cart_html' => view('components.mini-cart', compact('cart'))->render()
                ]);
            }

            return response()->json(['message' => 'Cập nhật thành công']);
        }
    }

    public function remove($id)
    {
        if($id) {
            $cart = session()->get('cart');
            if(isset($cart[$id])) {
                unset($cart[$id]);
                session()->put('cart', $cart);
            }
            
            if(request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'cart_count' => array_sum(array_column($cart, 'quantity')),
                    'mini_cart_html' => view('components.mini-cart', compact('cart'))->render()
                ]);
            }
            return redirect()->back()->with('success', 'Đã xóa sách khỏi giỏ hàng');
        }
    }

    public function getMiniCart()
    {
        $cart = session()->get('cart', []);
        return view('components.mini-cart', compact('cart'))->render();
    }
}