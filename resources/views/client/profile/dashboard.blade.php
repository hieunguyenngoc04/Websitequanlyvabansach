@extends('layouts.client')

@section('title', 'Bảng điều khiển tài khoản - Tri Thức Books')

@section('content')
<!-- Compact Page Header -->
<div class="bg-gray-100 border-b border-gray-200 py-8">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        <h1 class="text-2xl font-extrabold text-gray-900 uppercase tracking-tight">Bảng điều khiển</h1>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-10">
        <!-- Sidebar -->
        @include('client.profile.sidebar')

        <!-- Content Area -->
        <div class="lg:col-span-3 space-y-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <!-- Stat Card 1 -->
                <div class="bg-white rounded-lg border border-gray-200 p-6 flex flex-col justify-between shadow-sm">
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Đơn hàng</p>
                        <h3 class="text-2xl font-extrabold text-gray-900">{{ $stats['total_orders'] }}</h3>
                    </div>
                    <div class="mt-4 flex items-center gap-1.5 text-blue-600">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        <span class="text-[10px] font-bold uppercase tracking-wider">Tổng đơn hàng</span>
                    </div>
                </div>

                <!-- Stat Card 2 -->
                <div class="bg-white rounded-lg border border-gray-200 p-6 flex flex-col justify-between shadow-sm">
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Đã chi tiêu</p>
                        <h3 class="text-2xl font-extrabold text-primary-800">{{ number_format($stats['total_spent']) }}đ</h3>
                    </div>
                    <div class="mt-4 flex items-center gap-1.5 text-primary-700">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 8h6m-5 0a3 3 0 110 6H9l3 3m-3-6h6m6 1a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="text-[10px] font-bold uppercase tracking-wider">Đã hoàn thành</span>
                    </div>
                </div>

                <!-- Stat Card 3 -->
                <div class="bg-white rounded-lg border border-gray-200 p-6 flex flex-col justify-between shadow-sm">
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Chờ xử lý</p>
                        <h3 class="text-2xl font-extrabold text-amber-600">{{ $stats['pending_orders'] }}</h3>
                    </div>
                    <div class="mt-4 flex items-center gap-1.5 text-amber-600">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="text-[10px] font-bold uppercase tracking-wider">Đơn hàng mới</span>
                    </div>
                </div>

                <!-- Stat Card 4 -->
                <div class="bg-white rounded-lg border border-gray-200 p-6 flex flex-col justify-between shadow-sm">
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Yêu thích</p>
                        <h3 class="text-2xl font-extrabold text-red-600">{{ $stats['wishlist_count'] }}</h3>
                    </div>
                    <div class="mt-4 flex items-center gap-1.5 text-red-600">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                        <span class="text-[10px] font-bold uppercase tracking-wider">Danh sách ước</span>
                    </div>
                </div>
            </div>

            <!-- Welcome Profile Section -->
            <div class="bg-gradient-to-r from-primary-800 to-primary-900 rounded-lg text-white p-8 shadow-sm">
                <h2 class="text-xl font-extrabold uppercase tracking-wide">Xin chào, {{ $user->name }}!</h2>
                <p class="text-gray-200 text-[13px] mt-2 max-w-xl font-medium">Tại đây bạn có thể quản lý lịch sử mua hàng cá nhân, kiểm tra trạng thái đơn hàng hiện tại, quản lý sách yêu thích, và cập nhật thông tin bảo mật hồ sơ của mình.</p>
                <div class="mt-6 flex flex-wrap gap-4">
                    <a href="{{ route('profile.edit') }}" class="bg-white text-primary-900 font-bold px-6 py-2.5 rounded text-[10px] uppercase tracking-wider hover:bg-gray-100 transition-all">Sửa thông tin</a>
                    <a href="{{ route('books.index') }}" class="bg-transparent border border-white/30 text-white font-bold px-6 py-2.5 rounded text-[10px] uppercase tracking-wider hover:bg-white/10 transition-all">Khám phá kho sách</a>
                </div>
            </div>

            <!-- Recent Orders Section -->
            <div class="bg-white rounded-lg border border-gray-200 p-8 shadow-sm">
                <div class="flex justify-between items-center mb-6 pb-2 border-b border-gray-100">
                    <h3 class="text-[12px] font-extrabold text-gray-900 uppercase tracking-widest">Đơn hàng gần đây</h3>
                    <a href="{{ route('orders.index') }}" class="text-[11px] font-bold text-primary-800 hover:text-primary-900 uppercase tracking-wider">Tất cả đơn hàng &rarr;</a>
                </div>

                @if($recentOrders->count() > 0)
                    <div class="divide-y divide-gray-100">
                        @foreach($recentOrders as $order)
                            <div class="py-4 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-3">
                                        <span class="text-[13px] font-bold text-gray-900">#{{ $order->order_code }}</span>
                                        @php
                                            $statuses = [
                                                'pending' => ['text' => 'Chờ xử lý', 'color' => 'bg-yellow-50 text-yellow-700 border-yellow-100'],
                                                'processing' => ['text' => 'Đã xác nhận', 'color' => 'bg-blue-50 text-blue-700 border-blue-100'],
                                                'shipped' => ['text' => 'Đang giao', 'color' => 'bg-purple-50 text-purple-700 border-purple-100'],
                                                'delivered' => ['text' => 'Hoàn thành', 'color' => 'bg-green-50 text-green-700 border-green-100'],
                                                'cancelled' => ['text' => 'Đã hủy', 'color' => 'bg-red-50 text-red-700 border-red-100'],
                                                'returned' => ['text' => 'Trả hàng', 'color' => 'bg-gray-50 text-gray-700 border-gray-100'],
                                            ];
                                            $status = $statuses[$order->status] ?? ['text' => $order->status, 'color' => 'bg-gray-50 text-gray-700 border-gray-100'];
                                        @endphp
                                        <span class="px-2 py-0.5 border {{ $status['color'] }} rounded text-[9px] font-bold uppercase tracking-wider">
                                            {{ $status['text'] }}
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-gray-400 font-medium">Đặt lúc: {{ $order->created_at->format('d/m/Y H:i') }}</p>
                                </div>
                                <div class="flex items-center gap-6">
                                    <div class="text-right">
                                        <p class="text-[13px] font-extrabold text-gray-900">{{ number_format($order->total_amount) }}đ</p>
                                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tight">{{ $order->items->count() }} cuốn sách</p>
                                    </div>
                                    <a href="{{ route('orders.show', $order->order_code) }}" class="px-4 py-2 border border-gray-200 text-gray-700 rounded text-[10px] font-bold uppercase tracking-wider hover:bg-gray-50 transition-all">Chi tiết</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <svg class="h-10 w-10 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        <p class="text-gray-400 text-[11px] font-bold uppercase tracking-widest">Bạn chưa có đơn đặt hàng nào.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
