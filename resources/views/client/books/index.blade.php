@extends('layouts.client')

@section('title', (isset($category) ? $category->name : (isset($author) ? $author->name : 'Tất cả sách')) . ' - Tri Thức Books')

@section('content')
<!-- Compact Page Header -->
<div class="bg-gray-100 border-b border-gray-200 py-8">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        <nav class="mb-4" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2 text-[11px] font-bold uppercase text-gray-500">
                <li><a href="{{ route('home') }}" class="hover:text-primary-800 transition-colors">Trang chủ</a></li>
                <li><svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></li>
                <li class="text-primary-800">@if(isset($category)) {{ $category->name }} @elseif(isset($author)) {{ $author->name }} @else Tất cả sách @endif</li>
            </ol>
        </nav>
        <h1 class="text-2xl font-extrabold text-gray-900 uppercase tracking-tight">
            @if(isset($category))
                {{ $category->name }}
            @elseif(isset($author))
                Tác giả: {{ $author->name }}
            @else
                Tất cả sách
            @endif
        </h1>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 lg:px-8 py-10">
    <div class="flex flex-col lg:flex-row gap-10">
        <!-- Sidebar Filters -->
        <aside class="w-full lg:w-64 shrink-0">
            <form action="{{ route('books.index') }}" method="GET" id="filter-form" class="space-y-8 sticky top-32">
                @if(request('tim-kiem'))
                    <input type="hidden" name="tim-kiem" value="{{ request('tim-kiem') }}">
                @endif
                @if(request('khuyen-mai'))
                    <input type="hidden" name="khuyen-mai" value="{{ request('khuyen-mai') }}">
                @endif
                
                <div>
                    <h3 class="text-[12px] font-extrabold text-gray-900 uppercase tracking-wider mb-4 border-b border-gray-200 pb-2">Danh mục</h3>
                    <div class="space-y-2 max-h-[300px] overflow-y-auto pr-2 custom-scrollbar">
                        @foreach($categories as $cat)
                            <div class="space-y-2">
                                <label class="flex items-center group cursor-pointer">
                                    <input type="checkbox" name="danh-muc[]" value="{{ $cat->id }}" 
                                        class="h-4 w-4 rounded border-gray-300 text-primary-800 focus:ring-primary-800 transition-all"
                                        {{ (is_array(request('danh-muc')) && in_array($cat->id, request('danh-muc'))) || (isset($category) && $category->id == $cat->id) ? 'checked' : '' }}
                                        onchange="this.form.submit()">
                                    <span class="ml-2 text-[13px] font-bold text-gray-600 group-hover:text-primary-800 transition-colors uppercase truncate">{{ $cat->name }}</span>
                                    <span class="ml-auto text-[10px] text-gray-400 font-bold">{{ $cat->books_count }}</span>
                                </label>
                                @if($cat->children->count() > 0)
                                    <div class="ml-6 space-y-2">
                                        @foreach($cat->children as $child)
                                            <label class="flex items-center group cursor-pointer">
                                                <input type="checkbox" name="danh-muc[]" value="{{ $child->id }}" 
                                                    class="h-3.5 w-3.5 rounded border-gray-300 text-primary-800 focus:ring-primary-800 transition-all"
                                                    {{ (is_array(request('danh-muc')) && in_array($child->id, request('danh-muc'))) ? 'checked' : '' }}
                                                    onchange="this.form.submit()">
                                                <span class="ml-2 text-[12px] font-medium text-gray-500 group-hover:text-primary-800 transition-colors">{{ $child->name }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                @if(isset($authors) && $authors->count() > 0)
                <div>
                    <h3 class="text-[12px] font-extrabold text-gray-900 uppercase tracking-wider mb-4 border-b border-gray-200 pb-2">Tác giả</h3>
                    <div class="space-y-2 max-h-[200px] overflow-y-auto pr-2 custom-scrollbar">
                        @foreach($authors as $auth)
                            <label class="flex items-center group cursor-pointer">
                                <input type="checkbox" name="tac-gia[]" value="{{ $auth->id }}" 
                                    class="h-4 w-4 rounded border-gray-300 text-primary-800 focus:ring-primary-800 transition-all"
                                    {{ (is_array(request('tac-gia')) && in_array($auth->id, request('tac-gia'))) || (isset($author) && $author->id == $auth->id) ? 'checked' : '' }}
                                    onchange="this.form.submit()">
                                <span class="ml-2 text-[13px] font-bold text-gray-600 group-hover:text-primary-800 transition-colors uppercase truncate">{{ $auth->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                @endif

                @if(isset($publishers) && $publishers->count() > 0)
                <div>
                    <h3 class="text-[12px] font-extrabold text-gray-900 uppercase tracking-wider mb-4 border-b border-gray-200 pb-2">Nhà xuất bản</h3>
                    <div class="space-y-2 max-h-[200px] overflow-y-auto pr-2 custom-scrollbar">
                        @foreach($publishers as $pub)
                            <label class="flex items-center group cursor-pointer">
                                <input type="checkbox" name="nha-xuat-ban[]" value="{{ $pub->id }}" 
                                    class="h-4 w-4 rounded border-gray-300 text-primary-800 focus:ring-primary-800 transition-all"
                                    {{ (is_array(request('nha-xuat-ban')) && in_array($pub->id, request('nha-xuat-ban'))) ? 'checked' : '' }}
                                    onchange="this.form.submit()">
                                <span class="ml-2 text-[13px] font-bold text-gray-600 group-hover:text-primary-800 transition-colors uppercase truncate">{{ $pub->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                @endif

                <div>
                    <h3 class="text-[12px] font-extrabold text-gray-900 uppercase tracking-wider mb-4 border-b border-gray-200 pb-2">Hình thức</h3>
                    <div class="space-y-2">
                        <label class="flex items-center group cursor-pointer">
                            <input type="checkbox" name="hinh-thuc[]" value="Paperback" 
                                class="h-4 w-4 rounded border-gray-300 text-primary-800 focus:ring-primary-800 transition-all"
                                {{ is_array(request('hinh-thuc')) && in_array('Paperback', request('hinh-thuc')) ? 'checked' : '' }}
                                onchange="this.form.submit()">
                            <span class="ml-2 text-[13px] font-bold text-gray-600 group-hover:text-primary-800 transition-colors uppercase truncate">Bìa mềm</span>
                        </label>
                        <label class="flex items-center group cursor-pointer">
                            <input type="checkbox" name="hinh-thuc[]" value="Hardcover" 
                                class="h-4 w-4 rounded border-gray-300 text-primary-800 focus:ring-primary-800 transition-all"
                                {{ is_array(request('hinh-thuc')) && in_array('Hardcover', request('hinh-thuc')) ? 'checked' : '' }}
                                onchange="this.form.submit()">
                            <span class="ml-2 text-[13px] font-bold text-gray-600 group-hover:text-primary-800 transition-colors uppercase truncate">Bìa cứng</span>
                        </label>
                    </div>
                </div>

                <div>
                    <h3 class="text-[12px] font-extrabold text-gray-900 uppercase tracking-wider mb-4 border-b border-gray-200 pb-2">Trạng thái</h3>
                    <div class="space-y-2">
                        <label class="flex items-center group cursor-pointer">
                            <input type="checkbox" name="trang-thai" value="con-hang" 
                                class="h-4 w-4 rounded border-gray-300 text-primary-800 focus:ring-primary-800 transition-all"
                                {{ request('trang-thai') === 'con-hang' ? 'checked' : '' }}
                                onchange="this.form.submit()">
                            <span class="ml-2 text-[13px] font-bold text-gray-600 group-hover:text-primary-800 transition-colors uppercase truncate">Còn hàng</span>
                        </label>
                    </div>
                </div>

                <div>
                    <h3 class="text-[12px] font-extrabold text-gray-900 uppercase tracking-wider mb-4 border-b border-gray-200 pb-2">Khoảng giá</h3>
                    <div class="space-y-4">
                        <div class="flex items-center gap-2">
                            <input type="number" name="gia-min" value="{{ request('gia-min') }}" placeholder="Từ" class="w-full bg-white border border-gray-200 rounded px-3 py-2 text-[12px] focus:ring-1 focus:ring-primary-800 outline-none transition-all">
                            <span class="text-gray-300">-</span>
                            <input type="number" name="gia-max" value="{{ request('gia-max') }}" placeholder="Đến" class="w-full bg-white border border-gray-200 rounded px-3 py-2 text-[12px] focus:ring-1 focus:ring-primary-800 outline-none transition-all">
                        </div>
                        <button type="submit" class="w-full bg-gray-900 text-white text-[11px] font-bold py-2.5 rounded uppercase hover:bg-black transition-all">Áp dụng</button>
                    </div>
                </div>

                <a href="{{ route('books.index') }}" class="block text-center text-[11px] font-bold text-gray-400 uppercase tracking-tight hover:text-primary-800 transition-colors">Thiết lập lại</a>
            </form>
        </aside>

        <!-- Product Grid -->
        <main class="flex-1">
            <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-8 bg-white p-4 border border-gray-100 rounded-lg">
                <p class="text-[12px] font-bold text-gray-500">HIỂN THỊ <span class="text-primary-800">{{ $books->total() }}</span> KẾT QUẢ</p>
                <div class="flex items-center gap-3">
                    <span class="text-[11px] font-bold text-gray-400 uppercase">Sắp xếp:</span>
                    <select name="sap-xep" form="filter-form" onchange="this.form.submit()" class="text-[12px] font-bold bg-gray-50 border border-gray-100 rounded px-4 py-1.5 outline-none focus:ring-1 focus:ring-primary-800 cursor-pointer text-gray-700 uppercase">
                        <option value="moi-nhat" {{ request('sap-xep') == 'moi-nhat' ? 'selected' : '' }}>Mới nhất</option>
                        <option value="ban-chay" {{ request('sap-xep') == 'ban-chay' ? 'selected' : '' }}>Bán chạy</option>
                        <option value="gia-tang" {{ request('sap-xep') == 'gia-tang' ? 'selected' : '' }}>Giá tăng dần</option>
                        <option value="gia-giam" {{ request('sap-xep') == 'gia-giam' ? 'selected' : '' }}>Giá giảm dần</option>
                        <option value="ten-az" {{ request('sap-xep') == 'ten-az' ? 'selected' : '' }}>Tên A-Z</option>
                    </select>
                </div>
            </div>

            @if($books->isEmpty())
                <div class="text-center py-20 bg-white rounded-lg border border-gray-100">
                    <svg class="h-12 w-12 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    <h3 class="text-xl font-bold text-gray-900 mb-2 uppercase">Không tìm thấy sách</h3>
                    <p class="text-gray-500 text-sm mb-8">Thử thay đổi bộ lọc hoặc từ khóa tìm kiếm của bạn.</p>
                    <a href="{{ route('books.index') }}" class="inline-block bg-primary-800 text-white px-8 py-3 rounded font-bold text-xs uppercase tracking-wider hover:bg-primary-900 transition-colors">Tất cả sách</a>
                </div>
            @else
                <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($books as $book)
                        @include('components.book-card', ['book' => $book])
                    @endforeach
                </div>

                <div class="mt-12">
                    {{ $books->links() }}
                </div>
            @endif
        </main>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 3px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #d1d5db; }
</style>
@endsection
