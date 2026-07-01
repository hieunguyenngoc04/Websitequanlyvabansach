@extends('layouts.client')

@section('title', 'Kết quả tra cứu - Tri Thức Books')

@section('content')
<div class="bg-primary-900 py-16 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10 pointer-events-none">
        <svg class="h-full w-full" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none">
            <path d="M0 100 L100 0 L100 100 Z"></path>
        </svg>
    </div>
    <div class="mx-auto max-w-7xl px-6 lg:px-8 relative z-10 text-center">
        <h1 class="text-4xl md:text-5xl font-black text-white tracking-tight uppercase">THÔNG TIN ĐƠN HÀNG</h1>
        <div class="mt-6 h-1.5 w-24 bg-accent-500 mx-auto rounded-full"></div>
    </div>
</div>

<main class="mx-auto max-w-4xl px-6 lg:px-8 py-20">
    <div class="bg-white rounded-[50px] p-12 shadow-2xl border border-slate-100 relative z-20">
        <div class="flex flex-col md:flex-row justify-between items-start gap-10 mb-16 pb-10 border-b-2 border-slate-50">
            <div>
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-2">Mã đơn hàng</span>
                <h2 class="text-3xl font-black text-primary-800 tracking-tighter italic">#{{ $order->order_code }}</h2>
            </div>
            <div class="text-right">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-2">Trạng thái hiện tại</span>
                @php
                    $statuses = [
                        'pending' => ['text' => 'Đang chờ xử lý', 'color' => 'bg-yellow-50 text-yellow-700'],
                        'processing' => ['text' => 'Đã xác nhận', 'color' => 'bg-blue-50 text-blue-700'],
                        'shipped' => ['text' => 'Đang giao hàng', 'color' => 'bg-primary-50 text-primary-800'],
                        'delivered' => ['text' => 'Đã hoàn thành', 'color' => 'bg-green-50 text-green-700'],
                        'cancelled' => ['text' => 'Đã hủy', 'color' => 'bg-red-50 text-red-700'],
                        'returned' => ['text' => 'Trả hàng', 'color' => 'bg-gray-50 text-gray-700'],
                    ];
                    $currentStatus = $statuses[$order->status] ?? ['text' => $order->status, 'color' => 'bg-slate-50 text-slate-700'];
                @endphp
                <span class="inline-flex px-4 py-2 {{ $currentStatus['color'] }} text-xs font-black rounded-full uppercase tracking-widest">
                    {{ $currentStatus['text'] }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 mb-16">
            <div class="space-y-10">
                <section>
                    <h3 class="text-[10px] font-black text-primary-800 uppercase tracking-[0.2em] mb-6 flex items-center gap-3">
                        <span class="h-1.5 w-1.5 bg-primary-800 rounded-full"></span>
                        Thông tin người nhận
                    </h3>
                    <div class="space-y-2">
                        <p class="text-xl font-black text-slate-900 uppercase tracking-tight">{{ $order->shipping_name }}</p>
                        <p class="text-slate-500 font-bold tracking-widest text-sm">{{ $order->shipping_phone }}</p>
                    </div>
                </section>

                <section>
                    <h3 class="text-[10px] font-black text-primary-800 uppercase tracking-[0.2em] mb-6 flex items-center gap-3">
                        <span class="h-1.5 w-1.5 bg-primary-800 rounded-full"></span>
                        Địa chỉ giao hàng
                    </h3>
                    <p class="text-slate-600 font-medium leading-relaxed italic">{{ $order->shipping_address }}</p>
                </section>
            </div>

            <div class="space-y-10">
                <section>
                    <h3 class="text-[10px] font-black text-primary-800 uppercase tracking-[0.2em] mb-6 flex items-center gap-3">
                        <span class="h-1.5 w-1.5 bg-primary-800 rounded-full"></span>
                        Phương thức thanh toán
                    </h3>
                    @php
                        $paymentMethods = [
                            'COD' => 'Thanh toán khi nhận hàng (COD)',
                            'VNPay' => 'Ví điện tử / Thẻ VNPay',
                            'MoMo' => 'Ví điện tử MoMo',
                            'BankTransfer' => 'Chuyển khoản ngân hàng'
                        ];
                    @endphp
                    <p class="text-slate-900 font-black text-sm uppercase tracking-tight">
                        {{ $paymentMethods[$order->payment_method] ?? $order->payment_method }}
                    </p>
                </section>

                <section>
                    <h3 class="text-[10px] font-black text-primary-800 uppercase tracking-[0.2em] mb-6 flex items-center gap-3">
                        <span class="h-1.5 w-1.5 bg-primary-800 rounded-full"></span>
                        Thời gian đặt hàng
                    </h3>
                    <p class="text-slate-900 font-black text-sm uppercase tracking-tight">
                        {{ $order->created_at->format('d/m/Y H:i') }}
                    </p>
                </section>
            </div>
        </div>

        <div class="bg-slate-50 rounded-[40px] p-10 border border-slate-100">
            <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-8 text-center">Tóm tắt tác phẩm</h3>
            <ul role="list" class="space-y-8 mb-10">
                @foreach($order->items as $item)
                    <li class="flex items-center gap-6 group">
                        <div class="h-16 w-12 flex-shrink-0 overflow-hidden rounded-xl bg-white border border-slate-200 shadow-sm">
                            <img src="{{ asset('storage/' . $item->book->cover_image) }}" alt="{{ $item->book->title }}" class="h-full w-full object-cover">
                        </div>
                        <div class="flex-1">
                            <h4 class="text-xs font-black text-slate-900 uppercase tracking-tight mb-1">{{ $item->book->title }}</h4>
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Số lượng: {{ $item->quantity }} x {{ number_format($item->unit_price) }}đ</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-black text-slate-900 italic tracking-tight">{{ number_format($item->total_price) }}đ</p>
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="pt-8 border-t border-slate-200 space-y-4">
                <div class="flex justify-between items-center text-[10px] font-black uppercase tracking-widest text-slate-400">
                    <span>Tổng giá trị đơn hàng</span>
                    <span class="text-2xl font-black text-primary-800 tracking-tighter">{{ number_format($order->total_amount) }}đ</span>
                </div>
            </div>
        </div>
        
        <div class="mt-16 flex flex-col sm:flex-row items-center justify-center gap-6">
            <a href="{{ route('orders.tracking') }}" class="px-12 py-5 bg-white text-slate-900 font-black rounded-2xl border-2 border-slate-100 hover:bg-slate-50 hover:border-slate-200 transition-all text-center text-[10px] uppercase tracking-widest shadow-sm">
                ← Tra cứu mã khác
            </a>
            <a href="{{ route('home') }}" class="group relative w-full sm:w-auto bg-primary-800 text-white font-black px-12 py-5 rounded-2xl flex items-center justify-center gap-4 hover:bg-primary-700 transition-all shadow-2xl shadow-primary-200 overflow-hidden">
                <span class="relative z-10 text-[10px] uppercase tracking-widest">Quay lại trang chủ</span>
                <svg class="relative z-10 h-5 w-5 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
        </div>
    </div>
</main>
@endsection
