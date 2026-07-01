@extends('layouts.admin')

@section('content')
    <div class="space-y-6">
        @if(request('trash'))
            <div
                class="bg-red-50 border-l-4 border-red-500 p-4 rounded-xl mb-6 flex items-center gap-4 shadow-sm border border-red-100">
                <div class="h-10 w-10 rounded-full bg-red-100 flex items-center justify-center text-red-600 shrink-0 shadow-sm">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                        </path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-black text-red-800 uppercase tracking-tight">Chế độ Thùng Rác</h3>
                    <p class="text-xs text-red-600 mt-1">Bạn đang xem danh sách các cuốn sách đã bị xóa tạm thời.</p>
                </div>
            </div>
        @endif
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 tracking-tight">
                    {{ request('trash') ? 'Thùng rác sách' : 'Quản lý sách' }}
                </h1>
                <p class="text-gray-500 mt-1">
                    {{ request('trash') ? 'Danh sách sách đã xóa tạm thời.' : 'Quản lý kho sách và thông tin chi tiết sản phẩm.' }}
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.books.export', request()->all()) }}"
                    class="inline-flex items-center justify-center px-4 py-2.5 bg-white border border-gray-200 text-gray-700 font-bold rounded-xl hover:bg-gray-50 transition-all shadow-sm">
                    <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                    Xuất Excel
                </a>
                @if(request('trash'))
                    <a href="{{ route('admin.books.index') }}"
                        class="inline-flex items-center px-4 py-2.5 bg-gray-100 text-gray-700 font-bold rounded-xl hover:bg-gray-200 transition-all">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 15l-3-3m0 0l3-3m-3 3h8M3 12a9 9 0 1118 0 9 9 0 01-18 0z"></path>
                        </svg>
                        Quay lại
                    </a>
                @else
                    <a href="{{ route('admin.books.index', ['trash' => 1]) }}"
                        class="inline-flex items-center px-4 py-2.5 bg-red-50 text-red-700 font-bold rounded-xl hover:bg-red-100 transition-all border border-red-100">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                            </path>
                        </svg>
                        Thùng rác
                    </a>
                    <a href="{{ route('admin.books.create') }}"
                        class="inline-flex items-center justify-center px-4 py-2.5 bg-primary-600 text-white font-bold rounded-xl hover:bg-primary-700 transition-all shadow-lg shadow-primary-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Thêm sách mới
                    </a>
                @endif
            </div>
        </div>

        <!-- Advanced Filters -->
        <div class="premium-card p-6">
            <form action="{{ route('admin.books.index') }}" method="GET" class="space-y-4">
                @if(request('trash'))
                    <input type="hidden" name="trash" value="1">
                @endif
                <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    <!-- Search -->
                    <div class="lg:col-span-2 relative group">
                        <span
                            class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 group-focus-within:text-primary-500 transition-colors">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="block w-full pl-10 pr-3 py-2.5 border border-gray-100 bg-gray-50 rounded-xl leading-5 focus:bg-white focus:ring-2 focus:ring-primary-500 focus:outline-none transition-all sm:text-sm"
                            placeholder="Tìm tên sách, SKU hoặc ISBN...">
                    </div>

                    <!-- Category -->
                    <select name="category_id"
                        class="block w-full px-4 py-2.5 border border-gray-100 bg-gray-50 rounded-xl focus:bg-white focus:ring-2 focus:ring-primary-500 focus:outline-none transition-all sm:text-sm">
                        <option value="">Tất cả danh mục</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Status -->
                    <select name="status"
                        class="block w-full px-4 py-2.5 border border-gray-100 bg-gray-50 rounded-xl focus:bg-white focus:ring-2 focus:ring-primary-500 focus:outline-none transition-all sm:text-sm">
                        <option value="">Tất cả trạng thái</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Đang hoạt động</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Đang ẩn</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4 items-end">
                    <!-- Author -->
                    <select name="author_id"
                        class="block w-full px-4 py-2.5 border border-gray-100 bg-gray-50 rounded-xl focus:bg-white focus:ring-2 focus:ring-primary-500 focus:outline-none transition-all sm:text-sm">
                        <option value="">Tất cả tác giả</option>
                        @foreach($authors as $author)
                            <option value="{{ $author->id }}" {{ request('author_id') == $author->id ? 'selected' : '' }}>
                                {{ $author->name }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Publisher -->
                    <select name="publisher_id"
                        class="block w-full px-4 py-2.5 border border-gray-100 bg-gray-50 rounded-xl focus:bg-white focus:ring-2 focus:ring-primary-500 focus:outline-none transition-all sm:text-sm">
                        <option value="">Tất cả NXB</option>
                        @foreach($publishers as $pub)
                            <option value="{{ $pub->id }}" {{ request('publisher_id') == $pub->id ? 'selected' : '' }}>
                                {{ $pub->name }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Stock -->
                    <select name="stock"
                        class="block w-full px-4 py-2.5 border border-gray-100 bg-gray-50 rounded-xl focus:bg-white focus:ring-2 focus:ring-primary-500 focus:outline-none transition-all sm:text-sm">
                        <option value="">Tất cả tồn kho</option>
                        <option value="low" {{ request('stock') == 'low' ? 'selected' : '' }}>Sắp hết hàng (<=10)</option>
                        <option value="out" {{ request('stock') == 'out' ? 'selected' : '' }}>Hết hàng (0)</option>
                    </select>

                    <div class="flex items-center gap-2">
                        @if(request()->anyFilled(['search', 'category_id', 'author_id', 'publisher_id', 'status', 'stock']))
                            <a href="{{ route('admin.books.index', request('trash') ? ['trash' => 1] : []) }}"
                                class="px-4 py-2 text-gray-500 font-bold hover:text-red-600 transition-all text-sm">Xóa lọc</a>
                        @endif
                        <button type="submit"
                            class="flex-1 px-6 py-2.5 bg-primary-600 text-white font-bold rounded-xl hover:bg-primary-700 transition-all shadow-md">
                            Lọc danh sách
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <form id="bulk-action-form" action="{{ route('admin.books.bulk_action') }}" method="POST">
            @csrf
            <div class="premium-card">
                <div class="overflow-x-auto">
                    <table class="w-full text-left font-sans">
                        <thead>
                            <tr class="bg-gray-50/50 border-b border-gray-100">
                                <th class="px-6 py-4">
                                    <input type="checkbox" id="select-all"
                                        class="w-5 h-5 rounded-md border-gray-300 text-primary-600 focus:ring-primary-500 transition-all cursor-pointer">
                                </th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Sản phẩm</th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Tác giả & NXB
                                </th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Giá bán</th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">
                                    Tồn
                                    kho</th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Trạng thái
                                </th>
                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">
                                    Thao
                                    tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($books as $book)
                                <tr class="hover:bg-gray-50/70 transition-colors group">
                                    <td class="px-6 py-4">
                                        <input type="checkbox" name="ids[]" value="{{ $book->id }}"
                                            class="item-checkbox w-5 h-5 rounded-md border-gray-300 text-primary-600 focus:ring-primary-500 transition-all cursor-pointer">
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-4">
                                            @if($book->cover_image)
                                                <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}"
                                                    class="w-12 h-16 object-cover rounded shadow-sm">
                                            @else
                                                <div
                                                    class="w-12 h-16 bg-gray-100 rounded flex items-center justify-center text-gray-400">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                        </path>
                                                    </svg>
                                                </div>
                                            @endif
                                            <div class="min-w-0">
                                                <p
                                                    class="text-sm font-bold text-gray-900 group-hover:text-primary-600 transition-colors truncate">
                                                    {{ $book->title }}
                                                </p>
                                                <p class="text-xs text-gray-400 mt-1 uppercase tracking-tight">SKU:
                                                    {{ $book->sku ?? 'N/A' }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-medium text-gray-700">{{ $book->author->name }}</p>
                                        <p class="text-xs text-gray-500 mt-0.5">{{ $book->publisher->name }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-bold text-gray-900">{{ number_format($book->selling_price) }}đ
                                        </p>
                                        @if($book->original_price > $book->selling_price)
                                            <p class="text-xs text-gray-400 line-through mt-0.5">
                                                {{ number_format($book->original_price) }}đ
                                            </p>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($book->stock_quantity <= 10)
                                            <span
                                                class="bg-orange-50 text-orange-600 px-2 py-1 rounded-lg text-xs font-bold border border-orange-100">{{ $book->stock_quantity }}</span>
                                        @else
                                            <span class="text-sm font-medium text-gray-700">{{ $book->stock_quantity }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if(request('trash'))
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-red-100 text-red-700 text-xs font-bold">Đã
                                                xóa tạm</span>
                                        @else
                                            @if($book->is_active)
                                                <span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-green-100 text-green-700 text-xs font-bold">Hoạt
                                                    động</span>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-gray-100 text-gray-600 text-xs font-bold">Ẩn</span>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            @if(request('trash'))
                                                <button type="button"
                                                    onclick="submitRowAction('{{ route('admin.books.restore', $book->id) }}', 'restore')"
                                                    class="p-2 text-gray-400 hover:text-green-600 transition-all rounded-lg hover:bg-green-50"
                                                    title="Khôi phục">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                                        </path>
                                                    </svg>
                                                </button>
                                                <button type="button"
                                                    onclick="submitRowAction('{{ route('admin.books.force-delete', $book->id) }}', 'force-delete', 'CẢNH BÁO: Xóa vĩnh viễn không thể hoàn tác. Bạn chắc chắn?')"
                                                    class="p-2 text-gray-400 hover:text-red-600 transition-all rounded-lg hover:bg-red-50"
                                                    title="Xóa vĩnh viễn">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                        </path>
                                                    </svg>
                                                </button>
                                            @else
                                                <a href="{{ route('admin.books.edit', $book) }}"
                                                    class="p-2 text-gray-400 hover:text-primary-600 transition-all rounded-lg hover:bg-primary-50"
                                                    title="Chỉnh sửa">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                        </path>
                                                    </svg>
                                                </a>
                                                <button type="button"
                                                    onclick="submitRowAction('{{ route('admin.books.destroy', $book) }}', 'delete', 'Vào thùng rác?')"
                                                    class="p-2 text-gray-400 hover:text-red-600 transition-all rounded-lg hover:bg-red-50"
                                                    title="Vào thùng rác">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                        </path>
                                                    </svg>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-gray-500 italic">
                                        {{ request('trash') ? 'Thùng rác trống.' : 'Không tìm thấy cuốn sách nào.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $books->appends(request()->all())->links() }}
                </div>
            </div>
        </form>

        <!-- Bulk Action Bar -->
        <div id="bulk-action-bar"
            class="fixed bottom-6 left-1/2 -translate-x-1/2 bg-gray-900/90 backdrop-blur-md rounded-2xl px-6 py-4 flex items-center gap-6 shadow-2xl z-50 border border-white/10 opacity-0 pointer-events-none translate-y-10 transition-all duration-300">
            <div class="flex items-center gap-3 pr-6 border-r border-white/10">
                <span class="text-white font-bold" id="selected-count">0</span>
                <span class="text-gray-400 text-sm">đã chọn</span>
            </div>
            <div class="flex items-center gap-3">
                @if (request('trash'))
                    <button type="submit" form="bulk-action-form" name="action" value="restore"
                        class="px-4 py-2 bg-green-500/20 text-green-400 hover:bg-green-500 hover:text-white rounded-xl font-bold transition-all text-sm flex items-center gap-2">
                        Khôi phục
                    </button>
                    <button type="submit" form="bulk-action-form" name="action" value="force_delete"
                        class="px-4 py-2 bg-red-500/20 text-red-400 hover:bg-red-500 hover:text-white rounded-xl font-bold transition-all text-sm flex items-center gap-2"
                        onclick="return confirm('Xóa vĩnh viễn các mục đã chọn?')">
                        Xóa vĩnh viễn
                    </button>
                @else
                    <button type="submit" form="bulk-action-form" name="action" value="activate"
                        class="px-4 py-2 bg-blue-500/20 text-blue-400 hover:bg-blue-500 hover:text-white rounded-xl font-bold transition-all text-sm flex items-center gap-2">
                        Hiển thị
                    </button>
                    <button type="submit" form="bulk-action-form" name="action" value="deactivate"
                        class="px-4 py-2 bg-gray-500/20 text-gray-400 hover:bg-gray-500 hover:text-white rounded-xl font-bold transition-all text-sm flex items-center gap-2">
                        Ẩn
                    </button>
                    <button type="submit" form="bulk-action-form" name="action" value="delete"
                        class="px-4 py-2 bg-red-500/20 text-red-400 hover:bg-red-500 hover:text-white rounded-xl font-bold transition-all text-sm flex items-center gap-2">
                        Thùng rác
                    </button>
                @endif
            </div>
            <button type="button" onclick="cancelSelection()" class="text-gray-500 hover:text-white transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- Hidden form for row actions -->
    <form id="row-action-form" action="" method="POST" style="display: none;">
        @csrf
        <div id="method-field"></div>
    </form>

    <script>
        const selectAll = document.getElementById('select-all');
        const checkboxes = document.querySelectorAll('.item-checkbox');
        const bulkActionBar = document.getElementById('bulk-action-bar');
        const selectedCount = document.getElementById('selected-count');

        function updateActionBar() {
            const checkedCount = document.querySelectorAll('.item-checkbox:checked').length;
            if (selectedCount) selectedCount.textContent = checkedCount;

            if (bulkActionBar) {
                if (checkedCount > 0) {
                    bulkActionBar.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-10');
                } else {
                    bulkActionBar.classList.add('opacity-0', 'pointer-events-none', 'translate-y-10');
                }
            }
        }

        if (selectAll) {
            selectAll.addEventListener('change', function() {
                checkboxes.forEach(cb => cb.checked = this.checked);
                updateActionBar();
            });
        }

        checkboxes.forEach(cb => {
            cb.addEventListener('change', updateActionBar);
        });

        function cancelSelection() {
            if (selectAll) selectAll.checked = false;
            checkboxes.forEach(cb => cb.checked = false);
            updateActionBar();
        }

        function submitRowAction(url, action, confirmMessage = null) {
            if (confirmMessage && !confirm(confirmMessage)) {
                return;
            }

            const form = document.getElementById('row-action-form');
            const methodField = document.getElementById('method-field');
            
            form.action = url;
            
            if (action === 'delete' || action === 'force-delete') {
                methodField.innerHTML = '@method("DELETE")';
            } else {
                methodField.innerHTML = '';
            }
            
            form.submit();
        }
    </script>
@endsection