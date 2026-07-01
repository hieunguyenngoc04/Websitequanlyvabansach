@extends('layouts.client')

@section('title', 'Lịch sử đơn hàng - Tri Thức Books')

@section('content')
<!-- Compact Page Header -->
<div class="bg-gray-100 border-b border-gray-200 py-8">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        <h1 class="text-2xl font-extrabold text-gray-900 uppercase tracking-tight">Đơn hàng của tôi</h1>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-10">
        <!-- Profile Sidebar -->
        @include('client.profile.sidebar')

        <!-- Orders List -->
        <div class="lg:col-span-3">
            <!-- Search & Status Filter Form -->
            <form action="{{ route('orders.index') }}" method="GET" class="bg-white rounded border border-gray-200 p-4 mb-6 flex flex-col md:flex-row gap-4 items-center justify-between shadow-sm">
                <div class="relative w-full md:w-2/3">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm theo mã đơn hàng, tên hoặc số điện thoại..." 
                        class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded text-[13px] font-medium outline-none focus:border-primary-800 focus:ring-1 focus:ring-primary-800 transition-all text-gray-900 placeholder-gray-400">
                    <div class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                </div>
                <div class="flex gap-4 w-full md:w-1/3 justify-end">
                    <select name="status" onchange="this.form.submit();"
                        class="w-full md:w-auto px-4 py-2 border border-gray-200 rounded text-[13px] font-medium bg-white text-gray-700 outline-none focus:border-primary-800 focus:ring-1 focus:ring-primary-800 transition-all">
                        <option value="">Tất cả trạng thái</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                        <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Đã xác nhận</option>
                        <option value="shipped" {{ request('status') === 'shipped' ? 'selected' : '' }}>Đang giao</option>
                        <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Hoàn thành</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                        <option value="returned" {{ request('status') === 'returned' ? 'selected' : '' }}>Đã trả hàng</option>
                    </select>
                    @if(request('search') || request('status'))
                        <a href="{{ route('orders.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-500 rounded text-[13px] font-medium transition-all flex items-center justify-center shrink-0">
                            Xóa lọc
                        </a>
                    @endif
                </div>
            </form>

            @if($orders->count() > 0)
                <div class="space-y-4">
                    @foreach($orders as $order)
                        <div class="bg-white rounded border border-gray-200 p-6 hover:border-primary-800/30 transition-all">
                            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6 pb-4 border-b border-gray-100">
                                <div class="flex items-center gap-4">
                                    <div class="bg-gray-50 px-3 py-1 rounded border border-gray-200">
                                        <span class="text-[11px] font-bold text-gray-900">#{{ $order->order_code }}</span>
                                    </div>
                                    <span class="text-[11px] font-bold text-gray-400">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                                </div>
                                <div>
                                    @php
                                        $statuses = [
                                            'pending' => ['text' => 'Chờ xử lý', 'color' => 'bg-yellow-50 text-yellow-700 border-yellow-100'],
                                            'processing' => ['text' => 'Đã xác nhận', 'color' => 'bg-blue-50 text-blue-700 border-blue-100'],
                                            'shipped' => ['text' => 'Đang giao', 'color' => 'bg-purple-50 text-purple-700 border-purple-100'],
                                            'delivered' => ['text' => 'Hoàn thành', 'color' => 'bg-green-50 text-green-700 border-green-100'],
                                            'cancelled' => ['text' => 'Đã hủy', 'color' => 'bg-red-50 text-red-700 border-red-100'],
                                            'returned' => ['text' => 'Đã trả hàng', 'color' => 'bg-gray-50 text-gray-700 border-gray-100'],
                                        ];
                                        $status = $statuses[$order->status] ?? ['text' => $order->status, 'color' => 'bg-gray-50 text-gray-700 border-gray-100'];
                                    @endphp
                                    <span class="px-2.5 py-1 {{ $status['color'] }} border text-[10px] font-bold rounded uppercase tracking-wider">
                                        {{ $status['text'] }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="flex flex-wrap items-center justify-between gap-6">
                                <div class="flex items-center gap-2">
                                    <div class="flex -space-x-3">
                                        @foreach($order->items->take(4) as $item)
                                            <div class="h-12 w-9 rounded bg-gray-100 border border-white shadow-sm overflow-hidden">
                                                <img src="{{ asset('storage/' . $item->book->cover_image) }}" class="h-full w-full object-cover">
                                            </div>
                                        @endforeach
                                    </div>
                                    @if($order->items->count() > 4)
                                        <span class="text-[10px] font-bold text-gray-400">+{{ $order->items->count() - 4 }}</span>
                                    @endif
                                </div>
                                
                                <div class="flex items-center gap-8">
                                    <div class="text-right">
                                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-0.5">Tổng thanh toán</p>
                                        <p class="text-[16px] font-extrabold text-gray-900">{{ number_format($order->total_amount) }}đ</p>
                                    </div>
                                    <a href="{{ route('orders.show', $order->order_code) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-900 text-white rounded text-[11px] font-bold uppercase tracking-wider hover:bg-black transition-all">
                                        Chi tiết
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    
                    <div class="mt-8">
                        {{ $orders->links() }}
                    </div>
                </div>
            @else
                <div class="text-center py-20 bg-white rounded border border-gray-200">
                    <div class="bg-gray-50 h-20 w-20 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="h-10 w-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </div>
                    @if(request('search') || request('status'))
                        <h2 class="text-[16px] font-extrabold text-gray-900 mb-2 uppercase tracking-tight">Không tìm thấy đơn hàng nào khớp với tìm kiếm của bạn</h2>
                        <p class="text-gray-400 text-[12px] mb-8 font-medium">Vui lòng thử lại với từ khóa hoặc trạng thái khác.</p>
                        <a href="{{ route('orders.index') }}" class="inline-flex rounded bg-primary-800 px-8 py-3 text-[11px] font-bold text-white hover:bg-primary-900 transition-all uppercase tracking-widest">Xóa bộ lọc</a>
                    @else
                        <h2 class="text-[16px] font-extrabold text-gray-900 mb-2 uppercase tracking-tight">Bạn chưa có đơn hàng nào</h2>
                        <p class="text-gray-400 text-[12px] mb-8 font-medium">Bắt đầu khám phá kho tàng tri thức ngay hôm nay.</p>
                        <a href="{{ route('books.index') }}" class="inline-flex rounded bg-primary-800 px-8 py-3 text-[11px] font-bold text-white hover:bg-primary-900 transition-all uppercase tracking-widest">Khám phá ngay</a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
