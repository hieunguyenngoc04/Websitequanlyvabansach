@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Quản lý đơn hàng</h1>
            <p class="text-gray-500 mt-1">Theo dõi và xử lý các đơn hàng từ khách hàng.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.orders.export', request()->all()) }}" class="inline-flex items-center justify-center px-4 py-2.5 bg-white border border-gray-200 text-gray-700 font-bold rounded-xl hover:bg-gray-50 transition-all shadow-sm">
                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Xuất Excel
            </a>
        </div>
    </div>

    @if(request('trash'))
        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-xl mb-6 flex items-center gap-4 shadow-sm">
            <div class="h-10 w-10 rounded-full bg-red-100 flex items-center justify-center text-red-600 shrink-0">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
            </div>
            <div>
                <h3 class="text-sm font-black text-red-800 uppercase tracking-tight">Chế độ Thùng Rác</h3>
                <p class="text-xs text-red-600 mt-1">Các mục này là đơn hàng đã bị xóa tạm thời. Bạn có thể khôi phục hoặc xóa vĩnh viễn chúng.</p>
            </div>
        </div>
    @endif

    <!-- Advanced Filters -->
    <div class="premium-card p-6">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Search -->
                <div class="lg:col-span-2 relative group">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 group-focus-within:text-primary-500 transition-colors">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" 
                        class="block w-full pl-10 pr-3 py-2.5 border border-gray-100 bg-gray-50 rounded-xl leading-5 focus:bg-white focus:ring-2 focus:ring-primary-500 focus:outline-none transition-all sm:text-sm" placeholder="Tìm mã đơn hàng hoặc tên khách...">
                </div>

                <!-- Status -->
                <select name="status" class="block w-full px-4 py-2.5 border border-gray-100 bg-gray-50 rounded-xl focus:bg-white focus:ring-2 focus:ring-primary-500 focus:outline-none transition-all sm:text-sm">
                    <option value="">Tất cả trạng thái</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                    <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Đang xử lý</option>
                    <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Đang giao</option>
                    <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Đã giao</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                </select>

                <!-- Payment Method -->
                <select name="payment_method" class="block w-full px-4 py-2.5 border border-gray-100 bg-gray-50 rounded-xl focus:bg-white focus:ring-2 focus:ring-primary-500 focus:outline-none transition-all sm:text-sm">
                    <option value="">Phương thức thanh toán</option>
                    <option value="COD" {{ request('payment_method') == 'COD' ? 'selected' : '' }}>COD (Tiền mặt)</option>
                    <option value="VNPay" {{ request('payment_method') == 'VNPay' ? 'selected' : '' }}>VNPay</option>
                    <option value="MoMo" {{ request('payment_method') == 'MoMo' ? 'selected' : '' }}>MoMo</option>
                    <option value="BankTransfer" {{ request('payment_method') == 'BankTransfer' ? 'selected' : '' }}>Chuyển khoản</option>
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Date From -->
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-gray-400 uppercase w-12 text-right">Từ</span>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="block w-full px-4 py-2 border border-gray-100 bg-gray-50 rounded-xl focus:bg-white focus:ring-2 focus:ring-primary-500 focus:outline-none transition-all sm:text-sm">
                </div>
                <!-- Date To -->
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-gray-400 uppercase w-12 text-right">Đến</span>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="block w-full px-4 py-2 border border-gray-100 bg-gray-50 rounded-xl focus:bg-white focus:ring-2 focus:ring-primary-500 focus:outline-none transition-all sm:text-sm">
                </div>
                
                <div class="lg:col-start-3 lg:col-span-2 flex items-center gap-2">
                    <input type="hidden" name="trash" id="trash_input" value="{{ request('trash') }}">
                    <button type="button" onclick="document.getElementById('trash_input').value = (document.getElementById('trash_input').value === 'only' ? '' : 'only'); this.form.submit();"
                        class="flex-1 px-4 py-2.5 border rounded-xl font-bold transition-all text-sm
                        {{ request('trash') === 'only' ? 'bg-red-50 border-red-200 text-red-600 shadow-inner' : 'bg-white border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                        <svg class="w-5 h-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        {{ request('trash') === 'only' ? 'Đang xem Thùng rác' : 'Xem Thùng rác' }}
                    </button>
                    <button type="submit" class="flex-1 px-4 py-2.5 bg-gray-900 text-white font-bold rounded-xl hover:bg-gray-800 transition-all shadow-md">Lọc đơn</button>
                    @if(request()->anyFilled(['search', 'status', 'payment_method', 'date_from', 'date_to', 'trash']))
                        <a href="{{ route('admin.orders.index') }}" class="px-4 py-2.5 text-gray-500 font-bold hover:text-red-600 transition-all">Xóa</a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <div class="premium-card">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100">
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Mã đơn</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Khách hàng</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Ngày đặt</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Tổng tiền</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Trạng thái</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50/70 transition-colors group">
                            <td class="px-6 py-4">
                                <span class="text-sm font-bold text-gray-900 group-hover:text-primary-600 transition-colors">#{{ $order->order_code }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-gray-700">{{ $order->shipping_name }}</span>
                                    <span class="text-xs text-gray-400">{{ $order->shipping_phone }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $order->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm font-bold text-gray-900">{{ number_format($order->total_amount) }}đ</span>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $statusClasses = [
                                        'pending' => 'bg-yellow-100 text-yellow-700',
                                        'processing' => 'bg-blue-100 text-blue-700',
                                        'shipped' => 'bg-indigo-100 text-indigo-700',
                                        'delivered' => 'bg-green-100 text-green-700',
                                        'cancelled' => 'bg-red-100 text-red-700',
                                        'returned' => 'bg-gray-100 text-gray-700',
                                    ];
                                    $statusLabels = [
                                        'pending' => 'Chờ xử lý',
                                        'processing' => 'Đang xử lý',
                                        'shipped' => 'Đang giao',
                                        'delivered' => 'Đã giao',
                                        'cancelled' => 'Đã hủy',
                                        'returned' => 'Trả hàng',
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $statusClasses[$order->status] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ $statusLabels[$order->status] ?? $order->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if(request('trash') === 'only')
                                        <form action="{{ route('admin.orders.restore', $order->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="p-2 text-green-500 hover:bg-green-50 rounded-lg transition-all" title="Khôi phục">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.orders.force-delete', $order->id) }}" method="POST" onsubmit="return confirm('CẢNH BÁO: Xóa vĩnh viễn đơn hàng này? Thao tác này không thể khôi phục!')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-all" title="Xóa vĩnh viễn">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('admin.orders.show', $order) }}" class="p-2 text-gray-400 hover:bg-primary-50 hover:text-primary-600 rounded-lg transition-all" title="Xem chi tiết">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        </a>
                                        <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Chuyển đơn hàng này vào thùng rác?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-gray-400 hover:bg-red-50 hover:text-red-600 rounded-lg transition-all" title="Xóa tạm thời">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500 italic">Chưa có đơn hàng nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $orders->appends(request()->query())->links() }}
        </div>
@endsection
