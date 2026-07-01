@extends('layouts.client')

@section('title', 'Giỏ hàng - Tri Thức Books')

@section('content')
<!-- Compact Page Header -->
<div class="bg-gray-100 border-b border-gray-200 py-8">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        <h1 class="text-2xl font-extrabold text-gray-900 uppercase tracking-tight">Giỏ hàng của bạn</h1>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 lg:px-8 py-10">
    @if(count($cart) > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <div class="lg:col-span-2 space-y-4">
                @foreach($cart as $id => $details)
                <div class="flex gap-6 bg-white p-4 rounded border border-gray-200 hover:border-primary-800 transition-colors">
                    <div class="w-20 h-28 rounded border border-gray-100 overflow-hidden shrink-0 bg-gray-50">
                        @if($details['cover_image'])
                            <img src="{{ asset('storage/' . $details['cover_image']) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-300">
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1 flex flex-col min-w-0">
                        <div class="flex justify-between items-start gap-4 mb-2">
                            <h3 class="text-[14px] font-bold text-gray-900 hover:text-primary-800 transition-colors uppercase leading-snug truncate">
                                <a href="{{ route('books.show', $details['slug']) }}">{{ $details['title'] }}</a>
                            </h3>
                            <form action="{{ route('cart.remove', $id) }}" method="POST" class="shrink-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-600 transition-colors">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                        
                        <!-- Additional book details -->
                        <div class="flex flex-col gap-0.5 text-[11px] text-gray-500 font-bold uppercase tracking-tight mb-2">
                            <div>Tác giả: <span class="text-gray-700">{{ $details['author'] ?? 'Chưa cập nhật' }}</span></div>
                            <div>Nhà xuất bản: <span class="text-gray-700">{{ $details['publisher'] ?? 'Chưa cập nhật' }}</span></div>
                            <div>Còn lại: <span class="{{ ($details['stock_quantity'] ?? 0) <= 5 ? 'text-red-500 font-extrabold animate-pulse' : 'text-green-600' }}">{{ $details['stock_quantity'] ?? 0 }} cuốn</span></div>
                        </div>
                        
                        <div class="mt-auto flex items-center justify-between">
                            <div class="flex items-center border border-gray-200 rounded h-8">
                                <button class="w-8 h-full flex items-center justify-center text-gray-600 hover:bg-gray-50 update-cart" data-id="{{ $id }}" data-type="decrease">−</button>
                                <input type="number" value="{{ $details['quantity'] }}" readonly class="w-10 bg-transparent border-none text-center font-bold text-[13px] outline-none">
                                <button class="w-8 h-full flex items-center justify-center text-gray-600 hover:bg-gray-50 update-cart" data-id="{{ $id }}" data-type="increase">+</button>
                            </div>
                            <div class="text-right">
                                <span class="text-[15px] font-bold text-primary-800">{{ number_format($details['price'] * $details['quantity']) }}đ</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="lg:col-span-1">
                <div class="bg-gray-50 p-6 rounded border border-gray-200 sticky top-32">
                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between items-center text-[13px]">
                            <span class="text-gray-500">Tạm tính:</span>
                            <span class="font-bold text-gray-900 cart-subtotal">{{ number_format($total) }}đ</span>
                        </div>
                        @if($discount > 0)
                        <div class="flex justify-between items-center text-[13px] text-green-600">
                            <span class="flex items-center gap-1.5">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                                Giảm giá ({{ $coupon['code'] }}):
                            </span>
                            <span class="font-bold">-{{ number_format($discount) }}đ</span>
                        </div>
                        @endif
                        <div class="flex justify-between items-center text-[13px]">
                            <span class="text-gray-500">Giao hàng:</span>
                            <span class="text-[11px] font-bold text-primary-800 uppercase">Miễn phí</span>
                        </div>
                        <div class="pt-4 border-t border-gray-200 flex justify-between items-baseline">
                            <span class="text-[13px] font-bold text-gray-900 uppercase">Tổng cộng:</span>
                            <span class="text-2xl font-extrabold text-primary-800 tracking-tight cart-final-total">{{ number_format($finalTotal) }}đ</span>
                        </div>
                    </div>

                    <!-- Discount Code Section -->
                    <div class="mb-6 pt-6 border-t border-gray-100">
                        <form action="{{ route('cart.coupon.apply') }}" method="POST">
                            @csrf
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Mã giảm giá</label>
                            <div class="flex gap-2">
                                <input type="text" name="code" placeholder="Ví dụ: TRI-THUC-2024" class="flex-1 bg-white border border-gray-200 rounded px-3 py-2 text-[12px] outline-none focus:border-primary-800 transition-all font-bold">
                                <button type="submit" class="bg-gray-900 text-white px-4 py-2 rounded text-[10px] font-bold uppercase tracking-widest hover:bg-primary-800 transition-all">Áp dụng</button>
                            </div>
                        </form>
                        @if($coupon)
                            <div class="mt-2 flex items-center justify-between bg-green-50 px-3 py-2 rounded border border-green-100">
                                <span class="text-[10px] font-bold text-green-700 uppercase tracking-tight">Đang áp dụng: {{ $coupon['code'] }}</span>
                                <form action="{{ route('cart.coupon.remove') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-green-700 hover:text-red-600 transition-colors">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                    </button>
                                </form>
                            </div>
                        @endif
                        <div class="mt-4">
                            <a href="{{ route('promotions.index') }}" class="text-[10px] font-bold text-primary-800 uppercase tracking-widest flex items-center gap-1.5 hover:underline">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                Tìm mã giảm giá hiện có
                            </a>
                        </div>
                    </div>
                    
                    <a href="{{ route('checkout.index') }}" class="block w-full bg-primary-800 text-white text-center font-bold py-3 rounded hover:bg-primary-900 transition-all uppercase text-[12px] tracking-wider mb-4">
                        Tiến hành đặt hàng
                    </a>
                    
                    <a href="{{ route('books.index') }}" class="block text-center text-[11px] font-bold text-gray-400 hover:text-primary-800 transition-colors uppercase tracking-tight">← Tiếp tục mua sắm</a>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-20 bg-white rounded border border-gray-100 max-w-2xl mx-auto">
            <svg class="h-16 w-16 text-gray-200 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            <h2 class="text-xl font-bold text-gray-900 mb-2 uppercase">Giỏ hàng trống</h2>
            <p class="text-gray-500 text-sm mb-8">Bạn chưa có sản phẩm nào trong giỏ hàng.</p>
            <a href="{{ route('books.index') }}" class="inline-block bg-primary-800 text-white px-8 py-3 rounded font-bold text-xs uppercase tracking-wider hover:bg-primary-900 transition-colors">Khám phá sách ngay</a>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    document.querySelectorAll('.update-cart').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const type = this.getAttribute('data-type');
            const container = this.closest('.flex-col');
            const input = container.querySelector('input[type="number"]');
            const priceElement = container.querySelector('.text-primary-800');
            let quantity = parseInt(input.value);

            if (type === 'increase') {
                quantity++;
            } else if (type === 'decrease' && quantity > 1) {
                quantity--;
            }

            input.value = quantity;

            fetch('{{ route("cart.update") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ id, quantity })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    window.location.reload();
                } else {
                    showToast(data.message || 'Có lỗi xảy ra!', 'error');
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                }
            });
        });
    });
</script>
@endsection
