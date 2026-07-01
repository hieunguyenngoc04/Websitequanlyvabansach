@extends('layouts.client')

@section('title', 'Mã giảm giá - Tri Thức Books')

@section('content')
<div class="bg-gray-100 border-b border-gray-200 py-8">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        <h1 class="text-2xl font-extrabold text-gray-900 uppercase tracking-tight">Ưu đãi & Mã giảm giá</h1>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 lg:px-8 py-12">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($promotions as $promo)
        <!-- Coupon Card -->
        <div class="bg-white rounded-lg border-2 border-dashed border-primary-100 p-6 flex flex-col items-center text-center group hover:border-primary-800 transition-all">
            <div class="h-16 w-16 bg-primary-50 rounded-full flex items-center justify-center text-primary-800 mb-4 group-hover:bg-primary-800 group-hover:text-white transition-all">
                @if(strtoupper($promo->code) === 'FREESHIP')
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                @elseif($promo->discount_type == 'percent')
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path></svg>
                @else
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                @endif
            </div>
            <h3 class="text-[14px] font-extrabold text-gray-900 uppercase tracking-tight mb-2">
                @if(strtoupper($promo->code) === 'FREESHIP')
                    Giao hàng miễn phí
                @elseif($promo->discount_type == 'percent')
                    Giảm {{ (int)$promo->discount_value }}%
                @else
                    Giảm {{ number_format($promo->discount_value) }}đ
                @endif
            </h3>
            <p class="text-gray-500 text-[12px] mb-4">{{ $promo->description }}</p>
            <div class="text-[11px] text-gray-400 mb-6 space-y-1">
                @if($promo->min_order_value > 0)
                    <div>Đơn hàng từ: <span class="font-semibold text-gray-600">{{ number_format($promo->min_order_value) }}đ</span></div>
                @endif
                @if($promo->end_date)
                    <div>Hạn sử dụng: <span class="font-semibold text-gray-600">{{ date('d/m/Y', strtotime($promo->end_date)) }}</span></div>
                @endif
            </div>
            <div class="w-full bg-gray-50 border border-gray-100 rounded-lg p-3 flex items-center justify-between mt-auto">
                <span class="text-lg font-black text-primary-800 tracking-widest font-mono">{{ $promo->code }}</span>
                <button onclick="copyToClipboard('{{ $promo->code }}')" class="text-[10px] font-bold text-gray-400 hover:text-primary-800 uppercase tracking-widest">Sao chép</button>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12 bg-white rounded-lg border-2 border-dashed border-gray-100">
            <p class="text-gray-500 italic">Hiện tại chưa có chương trình khuyến mãi nào.</p>
        </div>
        @endforelse
    </div>
</div>

<script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            if (typeof showToast === 'function') {
                showToast('Đã sao chép mã: ' + text, 'success');
            } else {
                alert('Đã sao chép mã: ' + text);
            }
        });
    }
</script>
@endsection
