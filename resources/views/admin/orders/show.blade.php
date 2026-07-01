@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto space-y-8 pb-12">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.orders.index') }}" class="p-2 bg-white rounded-xl shadow-sm border border-gray-100 text-gray-500 hover:text-primary-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Chi tiết đơn hàng #{{ $order->order_code }}</h1>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold 
                        @if($order->status == 'pending') bg-yellow-100 text-yellow-700
                        @elseif($order->status == 'delivered') bg-green-100 text-green-700
                        @elseif($order->status == 'cancelled') bg-red-100 text-red-700
                        @else bg-blue-100 text-blue-700 @endif">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
                <p class="text-gray-500 text-sm mt-1">Đặt lúc {{ $order->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="flex flex-wrap items-end gap-4 bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
            @csrf
            @method('PUT')
            <div class="flex flex-col gap-1.5">
                <label class="text-[11px] text-gray-400 font-extrabold uppercase tracking-wider">Trạng thái đơn hàng</label>
                <select name="status" class="admin-select @error('status') error-input @enderror min-w-[160px] h-10 !py-2 px-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Đang xử lý</option>
                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Đang giao</option>
                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Đã giao</option>
                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                </select>
                @error('status') <p class="text-red-500 text-[10px]">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-[11px] text-gray-400 font-extrabold uppercase tracking-wider">Trạng thái thanh toán</label>
                @php
                    $currentPaymentStatus = $order->payment ? $order->payment->payment_status : 'pending';
                @endphp
                <select name="payment_status" class="admin-select @error('payment_status') error-input @enderror min-w-[160px] h-10 !py-2 px-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
                    <option value="pending" {{ $currentPaymentStatus == 'pending' ? 'selected' : '' }}>Chưa thanh toán</option>
                    <option value="completed" {{ $currentPaymentStatus == 'completed' ? 'selected' : '' }}>Đã thanh toán</option>
                    <option value="failed" {{ $currentPaymentStatus == 'failed' ? 'selected' : '' }}>Thanh toán thất bại</option>
                    <option value="refunded" {{ $currentPaymentStatus == 'refunded' ? 'selected' : '' }}>Đã hoàn tiền</option>
                </select>
                @error('payment_status') <p class="text-red-500 text-[10px]">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="h-10 px-6 bg-primary-600 hover:bg-primary-700 text-white font-bold rounded-xl transition-all shadow-md shadow-primary-200 hover:shadow-lg">
                Cập nhật
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Order Items -->
        <div class="lg:col-span-2 space-y-6">
            <div class="premium-card">
                <div class="p-6 border-b border-gray-100">
                    <h2 class="font-bold text-gray-900">Sản phẩm đã đặt</h2>
                </div>
                <div class="divide-y divide-gray-100">
                    @foreach($order->items as $item)
                    <div class="p-6 flex items-center gap-6 group">
                        <div class="w-16 h-20 bg-gray-50 rounded-lg overflow-hidden border border-gray-100 shrink-0">
                            @if($item->book->cover_image)
                                <img src="{{ asset('storage/' . $item->book->cover_image) }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="text-sm font-bold text-gray-900 truncate group-hover:text-primary-600 transition-colors">{{ $item->book->title }}</h3>
                            <p class="text-xs text-gray-500 mt-1">Số lượng: <b>{{ $item->quantity }}</b> x {{ number_format($item->unit_price) }}đ</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-gray-900">{{ number_format($item->total_price) }}đ</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="p-6 bg-gray-50/50 space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Tạm tính:</span>
                        <span class="font-medium text-gray-900">{{ number_format($order->sub_total) }}đ</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Phí vận chuyển:</span>
                        <span class="font-medium text-gray-900">{{ number_format($order->shipping_fee) }}đ</span>
                    </div>
                    @if($order->discount_amount > 0)
                    <div class="flex justify-between text-sm text-red-600">
                        <span>Giảm giá:</span>
                        <span>-{{ number_format($order->discount_amount) }}đ</span>
                    </div>
                    @endif
                    <div class="flex justify-between text-lg pt-3 border-t border-gray-200">
                        <span class="font-bold text-gray-900">Tổng cộng:</span>
                        <span class="font-bold text-primary-600">{{ number_format($order->total_amount) }}đ</span>
                    </div>
                </div>
            </div>

            <!-- Notes -->
            @if($order->order_note)
            <div class="premium-card p-6">
                <h2 class="font-bold text-gray-900 mb-4">Ghi chú từ khách hàng</h2>
                <div class="p-4 bg-yellow-50 border border-yellow-100 rounded-2xl text-sm text-yellow-800 italic">
                    "{{ $order->order_note }}"
                </div>
            </div>
            @endif
        </div>

        <!-- Order Information Sidebar -->
        <div class="space-y-6">
            <!-- Customer Info -->
            <div class="premium-card p-6">
                <h2 class="font-bold text-gray-900 mb-4">Thông tin khách hàng</h2>
                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-primary-50 rounded-xl flex items-center justify-center text-primary-600 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Người nhận</p>
                            <p class="text-sm font-bold text-gray-900">{{ $order->shipping_name }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.948V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Số điện thoại</p>
                            <p class="text-sm font-bold text-gray-900">{{ $order->shipping_phone }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-orange-50 rounded-xl flex items-center justify-center text-orange-600 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Địa chỉ giao hàng</p>
                            <p class="text-sm font-medium text-gray-700 leading-relaxed">{{ $order->shipping_address }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment & Shipping -->
            <div class="premium-card p-6 divide-y divide-gray-100">
                <div class="pb-4">
                    <h2 class="font-bold text-gray-900 mb-3 text-sm">Phương thức thanh toán</h2>
                    <div class="flex items-center gap-2">
                        <span class="px-3 py-1 bg-gray-100 rounded-lg text-xs font-bold text-gray-600">{{ $order->payment_method }}</span>
                        @if($order->payment && $order->payment->payment_status == 'completed')
                            <span class="text-[10px] font-bold text-green-600 uppercase">Đã thanh toán</span>
                        @else
                            <span class="text-[10px] font-bold text-orange-600 uppercase">Chưa thanh toán</span>
                        @endif
                    </div>
                </div>
                <div class="pt-4">
                    <h2 class="font-bold text-gray-900 mb-3 text-sm">Vận chuyển</h2>
                    <p class="text-sm font-medium text-gray-700">{{ $order->shippingMethod->name ?? 'Mặc định' }}</p>
                    <p class="text-xs text-gray-400 mt-1 italic">Dự kiến: {{ $order->shippingMethod->estimated_days ?? '3-5' }} ngày</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
