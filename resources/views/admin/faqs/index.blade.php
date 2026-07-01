@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Kịch bản Chat FAQ</h1>
            <p class="text-gray-500 mt-1">Quản lý các câu hỏi thường gặp và kịch bản trả lời tự động cho chatbot.</p>
        </div>
        <a href="{{ route('admin.faqs.create') }}" class="inline-flex items-center px-4 py-2.5 bg-primary-600 text-white font-bold rounded-xl hover:bg-primary-700 transition-all shadow-lg shadow-primary-200">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tạo câu hỏi mới
        </a>
    </div>

    <!-- Filters -->
    <div class="premium-card p-6">
        <form action="{{ route('admin.faqs.index') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Search -->
                <div class="lg:col-span-2 relative group">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 group-focus-within:text-primary-500 transition-colors">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" 
                        class="block w-full pl-10 pr-3 py-2.5 border border-gray-100 bg-gray-50 rounded-xl leading-5 focus:bg-white focus:ring-2 focus:ring-primary-500 focus:outline-none transition-all sm:text-sm" placeholder="Tìm câu hỏi, từ khóa, câu trả lời...">
                </div>

                <!-- Status -->
                <select name="status" class="block w-full px-4 py-2.5 border border-gray-100 bg-gray-50 rounded-xl focus:bg-white focus:ring-2 focus:ring-primary-500 focus:outline-none transition-all sm:text-sm">
                    <option value="">Tất cả trạng thái</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Đang hiển thị</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Đang ẩn</option>
                </select>

                <div class="flex items-center gap-2">
                    <button type="submit" class="flex-1 px-4 py-2.5 bg-gray-900 text-white font-bold rounded-xl hover:bg-gray-800 transition-all shadow-md">Lọc</button>
                    <a href="{{ route('admin.faqs.index') }}" class="px-4 py-2.5 bg-gray-100 text-gray-500 font-bold rounded-xl hover:bg-gray-200 transition-all text-center">Xóa</a>
                </div>
            </div>
        </form>
    </div>

    <div class="premium-card">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100">
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider w-16 text-center">Thứ tự</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider w-1/3">Câu hỏi</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider w-1/3">Từ khóa (Keywords)</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Trạng thái</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($faqs as $faq)
                    <tr class="hover:bg-gray-50/70 transition-colors group">
                        <td class="px-6 py-4 text-center">
                            <span class="text-sm font-bold text-gray-900 font-mono">{{ $faq->order_position }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-semibold text-gray-900 leading-snug">{{ $faq->question }}</div>
                            <div class="text-xs text-gray-400 mt-1 line-clamp-2 max-w-sm">{{ strip_tags($faq->answer) }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @if($faq->keywords)
                                <div class="flex flex-wrap gap-1">
                                    @foreach(explode(',', $faq->keywords) as $keyword)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded bg-primary-50 text-primary-700 text-xs font-semibold font-mono">{{ trim($keyword) }}</span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-xs text-gray-400 italic">Không có từ khóa</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($faq->is_active)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-green-100 text-green-700 text-xs font-bold">Đang hiển thị</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-gray-100 text-gray-600 text-xs font-bold">Đang ẩn</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2 text-gray-400">
                                <a href="{{ route('admin.faqs.edit', $faq) }}" class="p-2 hover:text-primary-600 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa câu hỏi FAQ này?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 hover:text-red-600 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500 italic">Chưa có câu hỏi FAQ nào được thiết lập.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $faqs->links() }}
        </div>
    </div>
</div>
@endsection
