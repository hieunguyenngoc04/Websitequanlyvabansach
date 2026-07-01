@extends('layouts.client')

@section('title', 'Đặt hàng thành công - ' . ($settings['site_name'] ?? 'Tri Thức Books'))

@section('content')
<div class="bg-primary-900 py-24 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10 pointer-events-none">
        <svg class="h-full w-full" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none">
            <path d="M0 100 L100 0 L100 100 Z"></path>
        </svg>
    </div>
    <div class="mx-auto max-w-7xl px-6 lg:px-8 relative z-10 text-center">
        <div class="inline-flex h-24 w-24 items-center justify-center rounded-full bg-accent-500 mb-10 shadow-2xl animate-bounce">
            <svg class="h-12 w-12 text-primary-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
        </div>
        <h1 class="text-4xl md:text-5xl font-black text-white tracking-tight uppercase mb-6">CẢM ƠN BẠN ĐÃ ĐẶT HÀNG!</h1>
        <p class="text-primary-100 text-lg font-medium max-w-2xl mx-auto">Hành trình tri thức của bạn sắp được tiếp nối. Chúng tôi đang chuẩn bị những trang sách tâm huyết nhất để gửi đến bạn.</p>
    </div>
</div>

<main class="mx-auto max-w-4xl px-6 lg:px-8 py-24">
    <div class="bg-white rounded-[50px] p-12 shadow-2xl border border-slate-100 relative -mt-32 z-20">
        <div class="flex flex-col md:flex-row justify-between items-start gap-10 mb-16 pb-10 border-b-2 border-slate-50">
            <div>
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-2">Mã đơn hàng</span>
                <h2 class="text-3xl font-black text-primary-800 tracking-tighter italic">#{{ $order->order_code }}</h2>
            </div>
            <div class="text-right">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-2">Ngày đặt hàng</span>
                <p class="text-lg font-black text-slate-900 uppercase tracking-tight">{{ $order->created_at->format('d/m/Y H:i') }}</p>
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
                    <span class="inline-flex px-4 py-2 bg-primary-50 text-primary-800 text-xs font-black rounded-full uppercase tracking-widest">
                        {{ $paymentMethods[$order->payment_method] ?? $order->payment_method }}
                    </span>
                </section>

                <section>
                    <h3 class="text-[10px] font-black text-primary-800 uppercase tracking-[0.2em] mb-6 flex items-center gap-3">
                        <span class="h-1.5 w-1.5 bg-primary-800 rounded-full"></span>
                        Trạng thái đơn hàng
                    </h3>
                    <span class="inline-flex px-4 py-2 bg-yellow-50 text-yellow-700 text-xs font-black rounded-full uppercase tracking-widest">
                        Đang chờ xử lý
                    </span>
                </section>
            </div>
        </div>

        <div class="bg-slate-50 rounded-[40px] p-10 border border-slate-100">
            <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-8 text-center">Danh sách tác phẩm</h3>
            <ul role="list" class="space-y-8 mb-10">
                @foreach($order->items as $item)
                    <li class="flex items-center gap-6 group">
                        <div class="h-20 w-14 flex-shrink-0 overflow-hidden rounded-xl bg-white border border-slate-200 shadow-sm">
                            <img src="{{ asset('storage/' . $item->book->cover_image) }}" alt="{{ $item->book->title }}" class="h-full w-full object-cover">
                        </div>
                        <div class="flex-1">
                            <h4 class="text-sm font-black text-slate-900 uppercase tracking-tight mb-1">{{ $item->book->title }}</h4>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Số lượng: {{ $item->quantity }} x {{ number_format($item->unit_price) }}đ</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-black text-slate-900 italic tracking-tight">{{ number_format($item->total_price) }}đ</p>
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="pt-8 border-t border-slate-200 space-y-4">
                <div class="flex justify-between items-center text-[10px] font-black uppercase tracking-widest text-slate-400">
                    <span>Tạm tính</span>
                    <span class="text-slate-900">{{ number_format($order->sub_total) }}đ</span>
                </div>
                <div class="flex justify-between items-center text-[10px] font-black uppercase tracking-widest text-slate-400">
                    <span>Phí vận chuyển</span>
                    <span class="text-slate-900">{{ number_format($order->shipping_fee) }}đ</span>
                </div>
                @if($order->discount_amount > 0)
                    <div class="flex justify-between items-center text-[10px] font-black uppercase tracking-widest text-slate-400">
                        <span>Giảm giá</span>
                        <span class="text-red-600">-{{ number_format($order->discount_amount) }}đ</span>
                    </div>
                @endif
                <div class="flex justify-between items-center pt-4 border-t border-slate-200">
                    <span class="text-xs font-black text-slate-900 uppercase tracking-[0.2em]">Tổng giá trị đơn hàng</span>
                    <span class="text-3xl font-black text-primary-800 tracking-tighter">{{ number_format($order->total_amount) }}đ</span>
                </div>
            </div>
        </div>
        
        <div class="mt-16 flex flex-col sm:flex-row items-center justify-center gap-6">
            <a href="{{ route('books.index') }}" class="group relative w-full sm:w-auto bg-primary-800 text-white font-black px-12 py-5 rounded-2xl flex items-center justify-center gap-4 hover:bg-primary-700 transition-all shadow-2xl shadow-primary-200 overflow-hidden">
                <span class="relative z-10 text-[10px] uppercase tracking-widest">Tiếp tục mua sắm</span>
                <svg class="relative z-10 h-5 w-5 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
            <a href="{{ route('home') }}" class="w-full sm:w-auto px-12 py-5 bg-white text-slate-900 font-black rounded-2xl border-2 border-slate-100 hover:bg-slate-50 hover:border-slate-200 transition-all text-center text-[10px] uppercase tracking-widest">
                Quay lại trang chủ
            </a>
        </div>
    </div>
</main>
@endsection
