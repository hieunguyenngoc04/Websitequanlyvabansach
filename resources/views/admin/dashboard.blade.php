@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    <!-- Header Section -->
    <div>
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Chào buổi chiều, Admin! 👋</h1>
        <p class="text-gray-500 mt-1">Đây là những gì đang diễn ra với cửa hàng của bạn hôm nay.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Revenue Card -->
        <div class="premium-card p-6 flex items-center gap-4 transition-all hover:shadow-xl hover:shadow-primary-100 group">
            <div class="w-14 h-14 bg-green-50 rounded-2xl flex items-center justify-center text-green-600 group-hover:scale-110 transition-transform">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Doanh thu</p>
                <p class="text-2xl font-bold text-gray-900 tracking-tight">{{ number_format($stats['total_revenue']) }}đ</p>
            </div>
        </div>

        <!-- Orders Card -->
        <div class="premium-card p-6 flex items-center gap-4 transition-all hover:shadow-xl hover:shadow-blue-100 group">
            <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 group-hover:scale-110 transition-transform">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Đơn hàng</p>
                <p class="text-2xl font-bold text-gray-900 tracking-tight">{{ $stats['total_orders'] }}</p>
            </div>
        </div>

        <!-- Books Card -->
        <div class="premium-card p-6 flex items-center gap-4 transition-all hover:shadow-xl hover:shadow-purple-100 group">
            <div class="w-14 h-14 bg-purple-50 rounded-2xl flex items-center justify-center text-purple-600 group-hover:scale-110 transition-transform">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Đầu sách</p>
                <p class="text-2xl font-bold text-gray-900 tracking-tight">{{ $stats['total_books'] }}</p>
            </div>
        </div>

        <!-- Categories Card -->
        <div class="premium-card p-6 flex items-center gap-4 transition-all hover:shadow-xl hover:shadow-orange-100 group">
            <div class="w-14 h-14 bg-orange-50 rounded-2xl flex items-center justify-center text-orange-600 group-hover:scale-110 transition-transform">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Danh mục</p>
                <p class="text-2xl font-bold text-gray-900 tracking-tight">{{ $stats['total_categories'] }}</p>
            </div>
        </div>
    </div>

    <!-- Recent Orders & Activities -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent Orders Table -->
        <div class="lg:col-span-2 premium-card">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <h2 class="font-bold text-gray-900">Đơn hàng gần đây</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-primary-600 hover:text-primary-700 transition-colors">Xem tất cả</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50/50">
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Mã đơn</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Khách hàng</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Tổng tiền</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($stats['recent_orders'] as $order)
                        <tr class="hover:bg-gray-50/50 transition-colors group">
                            <td class="px-6 py-4 font-bold text-gray-900">#{{ $order->order_code }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center text-xs font-bold text-gray-600">
                                        {{ substr($order->shipping_name, 0, 1) }}
                                    </div>
                                    <span class="text-sm font-medium text-gray-700">{{ $order->shipping_name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm font-bold text-gray-900">{{ number_format($order->total_amount) }}đ</td>
                            <td class="px-6 py-4 text-right">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold
                                    @if($order->status == 'pending') bg-yellow-100 text-yellow-700
                                    @elseif($order->status == 'delivered') bg-green-100 text-green-700
                                    @else bg-blue-100 text-blue-700 @endif">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500 italic">Không có đơn hàng nào gần đây.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Inventory Preview -->
        <div class="premium-card">
            <div class="p-6 border-b border-gray-100">
                <h2 class="font-bold text-gray-900">Tình trạng kho</h2>
            </div>
            <div class="p-6 space-y-6">
                <!-- Low Stock Alert -->
                <div class="p-4 bg-orange-50 border border-orange-100 rounded-2xl flex gap-3">
                    <svg class="w-5 h-5 text-orange-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <div>
                        <p class="text-sm font-bold text-orange-800">Cảnh báo sắp hết hàng</p>
                        <p class="text-xs text-orange-600 mt-1">Có {{ $stats['low_stock_books']->count() }} sản phẩm có số lượng dưới 10 bản.</p>
                    </div>
                </div>

                <!-- Simple List -->
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500 font-medium">Sách bán chạy nhất</span>
                        <a href="{{ route('admin.books.index') }}" class="text-xs font-bold text-primary-600">Xem tất cả</a>
                    </div>
                    <div class="space-y-3">
                        @forelse($stats['top_sellers'] as $book)
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-14 bg-gray-100 rounded-lg shrink-0 overflow-hidden">
                                @if($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-900 truncate">{{ $book->title }}</p>
                                <p class="text-xs text-gray-500">Đã bán: {{ $book->total_sold }} cuốn</p>
                            </div>
                        </div>
                        @empty
                        <p class="text-xs text-gray-500 italic">Chưa có dữ liệu bán hàng.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
