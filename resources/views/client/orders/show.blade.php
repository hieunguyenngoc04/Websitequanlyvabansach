@extends('layouts.client')

@section('title', 'Chi tiết đơn hàng - Tri Thức Books')

@section('content')
<!-- Compact Page Header -->
<div class="bg-gray-100 border-b border-gray-200 py-8">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-extrabold text-gray-900 uppercase tracking-tight">Chi tiết đơn hàng #{{ $order->order_code }}</h1>
            <a href="{{ route('orders.index') }}" class="text-[11px] font-bold text-gray-500 hover:text-primary-800 uppercase tracking-widest flex items-center gap-2">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Quay lại danh sách
            </a>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-10">
        <!-- Sidebar -->
        @include('client.profile.sidebar')

        <!-- Content Area -->
        <div class="lg:col-span-3">
            @if(session('error'))
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded text-sm font-bold flex items-center gap-3">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded text-sm font-bold flex items-center gap-3">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white rounded border border-gray-200 overflow-hidden">
                <!-- Order Status Summary -->
                <div class="bg-gray-50 border-b border-gray-200 px-8 py-6 flex flex-wrap items-center justify-between gap-6">
                    <div class="flex items-center gap-8">
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Ngày đặt hàng</p>
                            <p class="text-[14px] font-bold text-gray-900">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Trạng thái đơn hàng</p>
                            @php
                                $statuses = [
                                    'pending' => ['text' => 'Chờ xử lý', 'color' => 'bg-yellow-50 text-yellow-700 border-yellow-100'],
                                    'processing' => ['text' => 'Đã xác nhận', 'color' => 'bg-blue-50 text-blue-700 border-blue-100'],
                                    'shipped' => ['text' => 'Đang giao hàng', 'color' => 'bg-purple-50 text-purple-700 border-purple-100'],
                                    'delivered' => ['text' => 'Đã hoàn thành', 'color' => 'bg-green-50 text-green-700 border-green-100'],
                                    'cancelled' => ['text' => 'Đã hủy', 'color' => 'bg-red-50 text-red-700 border-red-100'],
                                    'returned' => ['text' => 'Trả hàng', 'color' => 'bg-gray-50 text-gray-700 border-gray-100'],
                                ];
                                $status = $statuses[$order->status] ?? ['text' => $order->status, 'color' => 'bg-gray-50 text-gray-700 border-gray-100'];
                            @endphp
                            <span class="px-2.5 py-1 {{ $status['color'] }} border text-[10px] font-bold rounded uppercase tracking-wider">
                                {{ $status['text'] }}
                            </span>
                        </div>
                    </div>
                    <div class="flex items-center gap-6">
                        <div class="text-right">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Phương thức thanh toán</p>
                            <p class="text-[14px] font-bold text-gray-900 uppercase">{{ $order->payment_method }}</p>
                        </div>
                        @if($order->status === 'pending')
                            <form action="{{ route('orders.cancel', $order->order_code) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này?');" class="inline">
                                @csrf
                                <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-750 text-white rounded text-[11px] font-bold uppercase tracking-wider hover:bg-red-700 transition-all">
                                    Hủy đơn hàng
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-12">
                        <!-- Shipping Info -->
                        <div class="space-y-6">
                            <div>
                                <h3 class="text-[12px] font-extrabold text-gray-900 uppercase tracking-widest mb-4 border-b border-gray-100 pb-2">Thông tin người nhận</h3>
                                <div class="space-y-2">
                                    <p class="text-[15px] font-bold text-gray-900">{{ $order->shipping_name }}</p>
                                    <p class="text-[13px] text-gray-600">{{ $order->shipping_phone }}</p>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-[12px] font-extrabold text-gray-900 uppercase tracking-widest mb-4 border-b border-gray-100 pb-2">Địa chỉ giao hàng</h3>
                                <p class="text-[13px] text-gray-600 leading-relaxed">{{ $order->shipping_address }}</p>
                            </div>
                        </div>

                        <!-- Delivery Info -->
                        <div class="space-y-6">
                            <div>
                                <h3 class="text-[12px] font-extrabold text-gray-900 uppercase tracking-widest mb-4 border-b border-gray-100 pb-2">Đơn vị vận chuyển</h3>
                                <div class="space-y-1">
                                    <p class="text-[15px] font-bold text-gray-900">{{ $order->shippingMethod->name ?? 'Giao hàng tiêu chuẩn' }}</p>
                                    <p class="text-[13px] text-gray-400">Dự kiến nhận hàng sau 2-4 ngày làm việc</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Items List -->
                    <div class="bg-gray-50 rounded border border-gray-100 overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100 bg-white">
                            <h3 class="text-[11px] font-bold text-gray-500 uppercase tracking-widest">Danh sách sản phẩm</h3>
                        </div>
                        <div class="divide-y divide-gray-100">
                            @foreach($order->items as $item)
                                <div class="px-6 py-4 flex items-center justify-between gap-6 hover:bg-gray-100/50 transition-all">
                                    <div class="flex items-center gap-4">
                                        <div class="h-16 w-12 flex-shrink-0 bg-white border border-gray-200 rounded overflow-hidden">
                                            <img src="{{ asset('storage/' . $item->book->cover_image) }}" class="h-full w-full object-cover">
                                        </div>
                                        <div>
                                            <h4 class="text-[14px] font-bold text-gray-900 mb-0.5">{{ $item->book->title }}</h4>
                                            <p class="text-[11px] text-gray-400 font-bold uppercase tracking-tight">{{ number_format($item->unit_price) }}đ x {{ $item->quantity }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-[14px] font-extrabold text-gray-900">{{ number_format($item->total_price) }}đ</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Totals Section -->
                        <div class="p-6 bg-white border-t border-gray-100">
                            <div class="max-w-[300px] ml-auto space-y-3">
                                <div class="flex justify-between items-center text-[12px]">
                                    <span class="text-gray-400 font-bold uppercase tracking-tight">Tạm tính:</span>
                                    <span class="text-gray-900 font-bold">{{ number_format($order->sub_total) }}đ</span>
                                </div>
                                <div class="flex justify-between items-center text-[12px]">
                                    <span class="text-gray-400 font-bold uppercase tracking-tight">Phí vận chuyển:</span>
                                    <span class="text-gray-900 font-bold">{{ number_format($order->shipping_fee) }}đ</span>
                                </div>
                                @if($order->discount_amount > 0)
                                    <div class="flex justify-between items-center text-[12px]">
                                        <span class="text-gray-400 font-bold uppercase tracking-tight">Giảm giá:</span>
                                        <span class="text-red-600 font-bold">-{{ number_format($order->discount_amount) }}đ</span>
                                    </div>
                                @endif
                                <div class="flex justify-between items-center pt-3 border-t border-gray-200">
                                    <span class="text-[13px] font-extrabold text-gray-900 uppercase tracking-widest">Tổng cộng:</span>
                                    <span class="text-[20px] font-extrabold text-primary-800">{{ number_format($order->total_amount) }}đ</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
