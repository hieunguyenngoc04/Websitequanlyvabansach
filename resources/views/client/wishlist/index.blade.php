@extends('layouts.client')

@section('title', 'Sách yêu thích - Tri Thức Books')

@section('content')
<!-- Compact Page Header -->
<div class="bg-gray-100 border-b border-gray-200 py-8">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        <h1 class="text-2xl font-extrabold text-gray-900 uppercase tracking-tight">Sách yêu thích</h1>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-10">
        <!-- Sidebar -->
        @include('client.profile.sidebar')

        <!-- Content Area -->
        <div class="lg:col-span-3">
            <!-- Search Filter Form -->
            <form action="{{ route('wishlist.index') }}" method="GET" class="bg-white rounded border border-gray-200 p-4 mb-6 flex gap-4 items-center justify-between shadow-sm">
                <div class="relative w-full">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm theo tên sách hoặc tên tác giả..." 
                        class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded text-[13px] font-medium outline-none focus:border-primary-800 focus:ring-1 focus:ring-primary-800 transition-all text-gray-900 placeholder-gray-400">
                    <div class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                </div>
                @if(request('search'))
                    <a href="{{ route('wishlist.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-500 rounded text-[13px] font-medium transition-all shrink-0">
                        Xóa lọc
                    </a>
                @endif
            </form>

            @if($wishlist->count() > 0)
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach($wishlist as $item)
                        @include('components.book-card', ['book' => $item->book])
                    @endforeach
                </div>
                
                <div class="mt-8">
                    {{ $wishlist->links() }}
                </div>
            @else
                <div class="text-center py-16 bg-white rounded border border-gray-200 shadow-sm">
                    <div class="bg-gray-50 h-16 w-16 rounded-full flex items-center justify-center mx-auto mb-4 border border-gray-100">
                        <svg class="h-8 w-8 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    </div>
                    @if(request('search'))
                        <p class="text-gray-900 text-[14px] font-extrabold mb-2 uppercase tracking-tight">Không tìm thấy sách yêu thích nào khớp với tìm kiếm của bạn</p>
                        <p class="text-gray-400 text-[12px] mb-8 font-medium">Vui lòng thử lại với tên sách hoặc tác giả khác.</p>
                        <a href="{{ route('wishlist.index') }}" class="inline-block px-6 py-2.5 rounded bg-primary-800 text-white text-[10px] font-bold uppercase tracking-widest hover:bg-primary-900 transition-all">Xóa bộ lọc</a>
                    @else
                        <p class="text-gray-400 text-[11px] font-bold uppercase tracking-widest mb-6">Danh sách yêu thích của bạn đang trống.</p>
                        <a href="{{ route('books.index') }}" class="inline-block px-6 py-2.5 rounded bg-primary-800 text-white text-[10px] font-bold uppercase tracking-widest hover:bg-primary-900 transition-all">Khám phá sách ngay</a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
