<div class="w-[320px] bg-white">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="text-[11px] font-bold text-gray-900 uppercase tracking-widest">Giỏ hàng</h3>
        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">{{ count($cart) }} sản phẩm</span>
    </div>

    @if(count($cart) > 0)
        @php
            $total = array_sum(array_map(function($item) { return $item['price'] * $item['quantity']; }, $cart));
            $freeShippingThreshold = 500000;
            $progress = min(($total / $freeShippingThreshold) * 100, 100);
            $remaining = $freeShippingThreshold - $total;
        @endphp
        
        <!-- Free Shipping Progress -->
        <div class="px-5 py-3 bg-gray-50 border-b border-gray-100">
            <div class="flex justify-between items-center mb-1.5">
                <span class="text-[9px] font-bold text-gray-500 uppercase tracking-tight">
                    @if($remaining > 0)
                        Mua thêm <span class="text-primary-800 font-extrabold">{{ number_format($remaining) }}đ</span> để Freeship
                    @else
                        Bạn đã được <span class="text-primary-800 font-extrabold">Miễn phí vận chuyển</span>
                    @endif
                </span>
                <span class="text-[9px] font-extrabold text-primary-800">{{ round($progress) }}%</span>
            </div>
            <div class="h-1 w-full bg-gray-200 rounded-full overflow-hidden">
                <div class="h-full bg-primary-800 transition-all duration-700" style="width: {{ $progress }}%"></div>
            </div>
        </div>

        <div class="max-h-[300px] overflow-y-auto custom-scrollbar divide-y divide-gray-50">
            @foreach($cart as $id => $details)
                <div class="px-5 py-4 flex gap-4 hover:bg-gray-50 transition-colors group">
                    <div class="flex items-center">
                        <input type="checkbox" checked class="h-3.5 w-3.5 text-primary-800 border-gray-200 rounded focus:ring-primary-800 cursor-pointer">
                    </div>
                    <div class="h-16 w-12 flex-shrink-0 bg-white border border-gray-200 rounded overflow-hidden">
                        @php $imgUrl = str_starts_with($details['cover_image'], 'http') ? $details['cover_image'] : asset('storage/' . $details['cover_image']); @endphp
                        @if($details['cover_image'])
                            <img src="{{ $imgUrl }}" alt="{{ $details['title'] }}" class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                             <div class="w-full h-full flex items-center justify-center bg-gray-50 text-gray-200">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="text-[12px] font-bold text-gray-900 truncate mb-1 uppercase tracking-tight">{{ $details['title'] }}</h4>
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold text-primary-800">{{ number_format($details['price']) }}đ</span>
                            <div class="flex items-center gap-3">
                                <span class="text-[10px] font-bold text-gray-400">x{{ $details['quantity'] }}</span>
                                <button onclick="removeFromCart('{{ $id }}')" class="text-gray-300 hover:text-red-500 transition-colors p-1">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="px-5 py-4 border-t border-gray-100 bg-white">
            <div class="flex items-center justify-between mb-4">
                <span class="text-[11px] font-bold text-gray-400 uppercase tracking-widest">Tạm tính</span>
                <span class="text-[15px] font-extrabold text-primary-800">{{ number_format($total) }}đ</span>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('cart.index') }}" class="block text-center py-2.5 rounded border border-gray-200 text-[10px] font-bold uppercase tracking-widest text-gray-600 hover:bg-gray-50 transition-all">Giỏ hàng</a>
                <a href="{{ route('checkout.index') }}" class="block text-center py-2.5 rounded bg-primary-800 text-white text-[10px] font-bold uppercase tracking-widest hover:bg-primary-900 transition-all">Thanh toán</a>
            </div>
        </div>
    @else
        <div class="py-12 text-center px-5">
            <div class="bg-gray-50 h-16 w-16 rounded-full flex items-center justify-center mx-auto mb-4 border border-gray-100">
                <svg class="h-8 w-8 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            </div>
            <p class="text-[11px] font-bold text-gray-900 uppercase tracking-widest">Giỏ hàng trống</p>
            <p class="text-[10px] text-gray-400 font-bold uppercase mt-1 tracking-tight">Cùng khám phá các tác phẩm mới nhé</p>
            <a href="{{ route('books.index') }}" class="inline-block mt-6 px-6 py-2.5 rounded bg-primary-800 text-white text-[10px] font-bold uppercase tracking-widest hover:bg-primary-900 transition-all">Mua sắm ngay</a>
        </div>
    @endif
</div>
