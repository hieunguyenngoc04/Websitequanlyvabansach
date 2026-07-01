@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">
                {{ request('trash') ? 'Thùng rác NXB' : 'Nhà xuất bản' }}
            </h1>
            <p class="text-gray-500 mt-1">
                {{ request('trash') ? 'Danh sách nhà xuất bản đã xóa tạm thời.' : 'Quản lý danh sách các đối tác xuất bản.' }}
            </p>
        </div>
        <div class="flex items-center gap-3">
            @if(request('trash'))
                <a href="{{ route('admin.publishers.index') }}" class="inline-flex items-center px-4 py-2.5 bg-gray-100 text-gray-700 font-bold rounded-xl hover:bg-gray-200 transition-all">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 15l-3-3m0 0l3-3m-3 3h8M3 12a9 9 0 1118 0 9 9 0 01-18 0z"></path></svg>
                    Quay lại danh sách
                </a>
            @else
                <a href="{{ route('admin.publishers.index', ['trash' => 1]) }}" class="inline-flex items-center px-4 py-2.5 bg-gray-100 text-gray-700 font-bold rounded-xl hover:bg-gray-200 transition-all">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    Thùng rác
                </a>
                <a href="{{ route('admin.publishers.create') }}" class="inline-flex items-center px-4 py-2.5 bg-primary-600 text-white font-bold rounded-xl hover:bg-primary-700 transition-all shadow-lg shadow-primary-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Thêm NXB
                </a>
            @endif
        </div>
    </div>

    @if(request('trash'))
        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-xl mb-6 flex items-center gap-4 shadow-sm">
            <div class="h-10 w-10 rounded-full bg-red-100 flex items-center justify-center text-red-600 shrink-0">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
            </div>
            <div>
                <h3 class="text-sm font-black text-red-800 uppercase tracking-tight">Chế độ Thùng Rác</h3>
                <p class="text-xs text-red-600 mt-1">Các mục này là nhà xuất bản đã bị xóa tạm thời. Bạn có thể khôi phục hoặc xóa vĩnh viễn chúng.</p>
            </div>
        </div>
    @endif

    <!-- Search Bar -->
    <div class="premium-card p-4">
        <form action="{{ route('admin.publishers.index') }}" method="GET" class="flex flex-wrap items-center gap-4">
            @if(request('trash'))
                <input type="hidden" name="trash" value="1">
            @endif
            <div class="flex-1 min-w-[300px] relative">
                <input type="text" name="search" value="{{ request('search') }}" 
                    placeholder="Tìm theo tên NXB hoặc email..." 
                    class="w-full pl-10 pr-4 py-2 bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-primary-500 transition-all">
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            
            <div class="flex items-center gap-2">
                <button type="submit" class="px-6 py-2 bg-primary-600 text-white font-bold rounded-xl hover:bg-primary-700 transition-all shadow-md">
                    Tìm kiếm
                </button>
                @if(request('search'))
                    <a href="{{ route('admin.publishers.index', request('trash') ? ['trash' => 1] : []) }}" class="px-4 py-2 text-gray-500 font-semibold hover:text-red-600 transition-colors">
                        Xóa lọc
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="premium-card">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100">
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Tên NXB</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Liên hệ</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Trạng thái</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($publishers as $publisher)
                        <tr class="hover:bg-gray-50/70 transition-colors group">
                            <td class="px-6 py-4">
                                <span class="text-sm font-bold text-gray-900 group-hover:text-primary-600 transition-colors">{{ $publisher->name }}</span>
                                <p class="text-xs text-gray-400 mt-0.5">{{ $publisher->website }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-600 truncate max-w-xs">{{ $publisher->email }}</div>
                                <div class="text-xs text-gray-400 mt-0.5">{{ $publisher->phone }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @if(request('trash'))
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-red-100 text-red-700 text-xs font-bold">
                                        Đã xóa tạm
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-green-100 text-green-700 text-xs font-bold">
                                        Đang hợp tác
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if(request('trash'))
                                        <form action="{{ route('admin.publishers.restore', $publisher->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="p-2 text-gray-400 hover:text-green-600 transition-colors tooltip" title="Khôi phục">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.publishers.force-delete', $publisher->id) }}" method="POST" onsubmit="return confirm('CẢNH BÁO: Hành động này sẽ xóa vĩnh viễn nhà xuất bản và không thể hoàn tác. Bạn có chắc chắn?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-gray-400 hover:text-red-600 transition-colors tooltip" title="Xóa vĩnh viễn">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('admin.publishers.edit', $publisher) }}" class="p-2 text-gray-400 hover:text-primary-600 transition-colors">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </a>
                                        <form action="{{ route('admin.publishers.destroy', $publisher) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn chuyển nhà xuất bản này vào thùng rác?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-gray-400 hover:text-red-600 transition-colors">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500 italic">
                                {{ request('trash') ? 'Thùng rác trống.' : 'Chưa có nhà xuất bản nào.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $publishers->appends(request()->all())->links() }}
        </div>
    </div>
</div>
@endsection
