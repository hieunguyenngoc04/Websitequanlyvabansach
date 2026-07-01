@extends('layouts.client')

@section('content')
<!-- Hero & Category Sidebar Section -->
<section class="bg-gray-50 border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 lg:px-8 py-6">
        <div class="flex gap-6">
            <!-- Left Sidebar Categories (Visible on Desktop) -->
            <aside class="hidden lg:block w-64 bg-white rounded-lg border border-gray-200 overflow-hidden shrink-0 shadow-sm">
                <div class="bg-primary-800 px-5 py-4">
                    <h3 class="text-[12px] font-black text-white uppercase tracking-widest flex items-center gap-3">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        DANH MỤC SÁCH
                    </h3>
                </div>
                <div class="py-2">
                    @foreach($categories->whereNull('parent_id')->take(11) as $category)
                        <a href="{{ route('books.category', $category->slug) }}" class="flex items-center justify-between px-5 py-3 text-[13px] font-bold text-gray-700 hover:bg-gray-50 hover:text-primary-800 transition-all group border-b border-gray-50 last:border-none">
                            <div class="flex items-center gap-3">
                                @if($category->icon_url)
                                    <img src="{{ str_starts_with($category->icon_url, 'http') ? $category->icon_url : asset('storage/' . $category->icon_url) }}" class="h-5 w-5 object-contain opacity-70 group-hover:opacity-100 transition-all grayscale group-hover:grayscale-0">
                                @else
                                    <svg class="h-4 w-4 text-gray-400 group-hover:text-primary-800 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                @endif
                                <span class="uppercase truncate">{{ $category->name }}</span>
                            </div>
                            <svg class="h-3 w-3 text-gray-300 group-hover:text-primary-800 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    @endforeach
                    <a href="{{ route('books.index') }}" class="block px-5 py-4 text-[11px] font-black text-primary-800 hover:bg-primary-50 border-t border-gray-100 uppercase text-center tracking-widest transition-all">Xem tất cả danh mục</a>
                </div>
            </aside>

            <!-- Hero Slider -->
            <div class="flex-1 min-w-0">
                <div class="relative rounded-lg overflow-hidden group aspect-[16/9] md:aspect-[21/8] lg:h-[480px] lg:aspect-auto shadow-sm">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/30 to-transparent z-10"></div>
                    <img src="{{ asset('storage/hero.png') }}" alt="Hero" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-1000">
                    <div class="absolute inset-0 z-20 flex flex-col justify-center px-12 md:px-20 text-white">
                        <span class="inline-block bg-accent-500 text-white text-[10px] font-black uppercase tracking-[0.3em] px-3 py-1.5 rounded-full mb-6 self-start">Tri Thức Books 2026</span>
                        <h1 class="text-3xl md:text-6xl font-black tracking-tighter mb-6 max-w-2xl leading-[1.1] uppercase">
                            Mở Ra Cánh Cửa <br> <span class="text-accent-400">Tương Lai</span>
                        </h1>
                        <p class="text-[13px] md:text-lg text-gray-200 max-w-md mb-10 leading-relaxed font-medium opacity-90">Hàng ngàn tựa sách mới, ưu đãi hấp dẫn đang chờ đón bạn. Miễn phí vận chuyển cho mọi đơn hàng từ hôm nay.</p>
                        <div class="flex flex-wrap gap-4">
                            <a href="{{ route('books.index') }}" class="bg-white text-primary-900 px-10 py-4 rounded font-black text-[11px] hover:bg-accent-400 hover:text-white transition-all uppercase tracking-widest shadow-xl shadow-black/20">Khám phá ngay</a>
                            <a href="{{ route('promotions.index') }}" class="bg-black/20 backdrop-blur-md text-white border border-white/30 px-10 py-4 rounded font-black text-[11px] hover:bg-white/10 transition-all uppercase tracking-widest">Săn ưu đãi</a>
                        </div>
                    </div>
                </div>
                
                <!-- Trust Badges (Mini) -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
                    <div class="flex items-center gap-3 bg-white p-3 rounded border border-gray-100">
                        <div class="h-8 w-8 rounded-full bg-primary-50 flex items-center justify-center text-primary-800">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold text-gray-800 uppercase">Sách Chính Hãng</p>
                            <p class="text-[9px] text-gray-500">Cam kết 100%</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 bg-white p-3 rounded border border-gray-100">
                        <div class="h-8 w-8 rounded-full bg-primary-50 flex items-center justify-center text-primary-800">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold text-gray-800 uppercase">Giao Hàng Nhanh</p>
                            <p class="text-[9px] text-gray-500">Toàn quốc 2-3 ngày</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 bg-white p-3 rounded border border-gray-100">
                        <div class="h-8 w-8 rounded-full bg-primary-50 flex items-center justify-center text-primary-800">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16l4-2 4 2 4-2 4 2z"></path></svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold text-gray-800 uppercase">Đổi Trả Dễ Dàng</p>
                            <p class="text-[9px] text-gray-500">Trong vòng 7 ngày</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 bg-white p-3 rounded border border-gray-100">
                        <div class="h-8 w-8 rounded-full bg-primary-50 flex items-center justify-center text-primary-800">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold text-gray-800 uppercase">Hỗ Trợ 24/7</p>
                            <p class="text-[9px] text-gray-500">Hotline: 1900 1234</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Categories (Circles with Images) -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        <div class="flex items-center justify-between mb-10">
            <h2 class="text-lg font-extrabold text-gray-900 uppercase tracking-widest border-l-4 border-primary-800 pl-4">DANH MỤC NỔI BẬT</h2>
        </div>
        <div class="relative group">
            <div id="category-slider" class="flex gap-6 overflow-x-auto scrollbar-hide pb-4 scroll-smooth">
                @foreach($categories as $category)
                    <a href="{{ route('books.category', $category->slug) }}" class="group text-center min-w-[120px] md:min-w-[140px]">
                        <div class="relative aspect-square rounded-full overflow-hidden mb-4 border border-gray-100 group-hover:border-primary-800 transition-all p-1">
                            <div class="w-full h-full rounded-full overflow-hidden bg-gray-50 flex items-center justify-center">
                                @if($category->icon_url)
                                    <img src="{{ str_starts_with($category->icon_url, 'http') ? $category->icon_url : asset('storage/' . $category->icon_url) }}" alt="{{ $category->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                @else
                                    <svg class="h-8 w-8 text-gray-200 group-hover:text-primary-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                @endif
                            </div>
                        </div>
                        <span class="text-[11px] font-bold text-gray-700 group-hover:text-primary-800 transition-colors uppercase tracking-tight line-clamp-1 px-1">{{ $category->name }}</span>
                    </a>
                @endforeach
            </div>
            <!-- Navigation Arrows -->
            <button onclick="document.getElementById('category-slider').scrollBy({left: -300, behavior: 'smooth'})" class="absolute -left-4 top-1/2 -translate-y-1/2 bg-white p-2 rounded-full shadow-lg border border-gray-100 text-gray-400 hover:text-primary-800 opacity-0 group-hover:opacity-100 transition-opacity hidden md:flex items-center justify-center">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </button>
            <button onclick="document.getElementById('category-slider').scrollBy({left: 300, behavior: 'smooth'})" class="absolute -right-4 top-1/2 -translate-y-1/2 bg-white p-2 rounded-full shadow-lg border border-gray-100 text-gray-400 hover:text-primary-800 opacity-0 group-hover:opacity-100 transition-opacity hidden md:flex items-center justify-center">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>
        </div>
    </div>
</section>

<!-- Bestsellers Section (Grid 5) -->
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-xl font-extrabold text-gray-900 uppercase tracking-tight border-l-4 border-primary-800 pl-4">SÁCH BÁN CHẠY</h2>
            <a href="{{ route('books.index', ['sort' => 'popular']) }}" class="text-[12px] font-bold text-primary-800 hover:underline uppercase">Xem tất cả</a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
            @foreach($featuredBooks->take(5) as $book)
                @include('components.book-card', ['book' => $book])
            @endforeach
        </div>
    </div>
</section>

<!-- New Arrivals Section (Grid 5) -->
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-xl font-extrabold text-gray-900 uppercase tracking-tight border-l-4 border-accent-500 pl-4">MỚI CẬP NHẬT</h2>
            <a href="{{ route('books.index', ['sort' => 'latest']) }}" class="text-[12px] font-bold text-primary-800 hover:underline uppercase">Xem tất cả</a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
            @foreach($newBooks->take(10) as $book)
                @include('components.book-card', ['book' => $book])
            @endforeach
        </div>
    </div>
</section>

<!-- Promotion Banners -->
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-primary-900 rounded-lg p-6 text-white relative overflow-hidden h-40 flex flex-col justify-center">
                <div class="relative z-10">
                    <h3 class="text-lg font-bold mb-2">SÁCH NGOẠI VĂN</h3>
                    <p class="text-xs text-gray-300 mb-4">Giảm đến 30% hàng nhập khẩu</p>
                    <a href="#" class="inline-block bg-white text-primary-900 px-4 py-1.5 rounded text-[11px] font-bold uppercase">Khám phá</a>
                </div>
                <svg class="absolute -right-4 -bottom-4 h-32 w-32 text-white/10" fill="currentColor" viewBox="0 0 24 24"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            </div>
            <div class="bg-gray-900 rounded-lg p-6 text-white relative overflow-hidden h-40 flex flex-col justify-center">
                <div class="relative z-10">
                    <h3 class="text-lg font-bold mb-2">TẠP CHÍ VĂN HỌC</h3>
                    <p class="text-xs text-gray-300 mb-4">Số mới nhất tháng 05/2026</p>
                    <a href="#" class="inline-block bg-white text-gray-900 px-4 py-1.5 rounded text-[11px] font-bold uppercase">Xem ngay</a>
                </div>
            </div>
            <div class="bg-accent-500 rounded-lg p-6 text-white relative overflow-hidden h-40 flex flex-col justify-center">
                <div class="relative z-10">
                    <h3 class="text-lg font-bold mb-2">COMBO TIẾT KIỆM</h3>
                    <p class="text-xs text-red-100 mb-4">Mua trọn bộ giảm ngay 100k</p>
                    <a href="#" class="inline-block bg-white text-accent-500 px-4 py-1.5 rounded text-[11px] font-bold uppercase">Mua ngay</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Dynamic Sections -->
@foreach($categorySections as $section)
    @if($section->books->count() > 0)
    <section class="py-12 {{ $loop->even ? 'bg-gray-50' : 'bg-white' }}">
        <div class="max-w-7xl mx-auto px-4 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-xl font-extrabold text-gray-900 uppercase tracking-tight">{{ $section->name }}</h2>
                <a href="{{ route('books.category', $section->slug) }}" class="text-[12px] font-bold text-primary-800 hover:underline uppercase">Xem thêm</a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                @foreach($section->books->take(5) as $book)
                    @include('components.book-card', ['book' => $book])
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endforeach

<!-- Newsletter -->
<section class="bg-primary-800 py-16">
    <div class="max-w-3xl mx-auto px-4 text-center">
        <h2 class="text-2xl font-extrabold text-white mb-4 uppercase tracking-wider">ĐĂNG KÝ NHẬN TIN</h2>
        <p class="text-primary-100 text-sm mb-8 leading-relaxed">Cập nhật những đầu sách mới nhất và ưu đãi độc quyền từ Tri Thức Books.</p>
        <form class="flex gap-2">
            <input type="email" placeholder="Địa chỉ email của bạn..." class="flex-1 bg-white border-none rounded px-4 py-3 text-sm focus:ring-2 focus:ring-primary-400">
            <button class="bg-gray-900 text-white px-8 py-3 rounded font-bold text-sm hover:bg-black transition-colors uppercase">Gửi ngay</button>
        </form>
    </div>
</section>
@endsection
