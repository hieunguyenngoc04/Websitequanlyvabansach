@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Mã khuyến mãi</h1>
            <p class="text-gray-500 mt-1">Quản lý các chương trình ưu đãi và giảm giá.</p>
        </div>
        <a href="{{ route('admin.promotions.create') }}" class="inline-flex items-center px-4 py-2.5 bg-primary-600 text-white font-bold rounded-xl hover:bg-primary-700 transition-all shadow-lg shadow-primary-200">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tạo mã mới
        </a>
    </div>

    <!-- Filters -->
    <div class="premium-card p-6">
        <form action="{{ route('admin.promotions.index') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Search -->
                <div class="lg:col-span-2 relative group">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 group-focus-within:text-primary-500 transition-colors">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" 
                        class="block w-full pl-10 pr-3 py-2.5 border border-gray-100 bg-gray-50 rounded-xl leading-5 focus:bg-white focus:ring-2 focus:ring-primary-500 focus:outline-none transition-all sm:text-sm" placeholder="Tìm mã code hoặc mô tả...">
                </div>

                <!-- Status -->
                <select name="status" class="block w-full px-4 py-2.5 border border-gray-100 bg-gray-50 rounded-xl focus:bg-white focus:ring-2 focus:ring-primary-500 focus:outline-none transition-all sm:text-sm">
                    <option value="">Tất cả trạng thái</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Đang hoạt động</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Đang ẩn / Hết hạn</option>
                </select>

                <div class="flex items-center gap-2">
                    <button type="submit" class="flex-1 px-4 py-2.5 bg-gray-900 text-white font-bold rounded-xl hover:bg-gray-800 transition-all shadow-md">Lọc</button>
                    <a href="{{ route('admin.promotions.index') }}" class="px-4 py-2.5 bg-gray-100 text-gray-500 font-bold rounded-xl hover:bg-gray-200 transition-all text-center">Xóa</a>
                </div>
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
            </div>
        </form>
    </div>

    <div class="premium-card">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100">
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Mã / Mô tả</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Loại giảm</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Đã dùng</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Thời hạn</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Trạng thái</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($promotions as $promo)
                    <tr class="hover:bg-gray-50/70 transition-colors group">
                        <td class="px-6 py-4">
                            <span class="text-sm font-bold text-primary-600 font-mono">{{ $promo->code }}</span>
                            <p class="text-xs text-gray-400 mt-0.5 truncate max-w-[200px]">{{ $promo->description }}</p>
                        </td>
                        <td class="px-6 py-4">
                            @if($promo->discount_type == 'percent')
                                <span class="text-sm font-bold text-gray-900">{{ (int)$promo->discount_value }}%</span>
                            @else
                                <span class="text-sm font-bold text-gray-900">{{ number_format($promo->discount_value) }}đ</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="text-sm font-medium text-gray-700">{{ $promo->used_count }} / {{ $promo->usage_limit ?? '∞' }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col text-xs space-y-1">
                                <span class="text-gray-500">Bắt đầu: {{ $promo->start_date ? date('d/m/Y', strtotime($promo->start_date)) : 'N/A' }}</span>
                                <span class="text-gray-500">Kết thúc: {{ $promo->end_date ? date('d/m/Y', strtotime($promo->end_date)) : 'N/A' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($promo->is_active && (!$promo->end_date || $promo->end_date >= now()))
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-green-100 text-green-700 text-xs font-bold">Đang chạy</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-gray-100 text-gray-600 text-xs font-bold">Hết hạn / Ẩn</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2 text-gray-400">
                                <a href="{{ route('admin.promotions.edit', $promo) }}" class="p-2 hover:text-primary-600 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                <form action="{{ route('admin.promotions.destroy', $promo) }}" method="POST" onsubmit="return confirm('Xóa mã này?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 hover:text-red-600 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-6 py-12 text-center text-gray-500 italic">Chưa có mã khuyến mãi nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $promotions->links() }}
        </div>
    </div>
</div>
@endsection