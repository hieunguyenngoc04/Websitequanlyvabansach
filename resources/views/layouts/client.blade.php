<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', $settings['site_name'] ?? 'Tri Thức Books')</title>
    @if(isset($settings['site_favicon']) && $settings['site_favicon'])
        <link rel="icon" href="{{ asset('storage/' . $settings['site_favicon']) }}" type="image/x-icon">
    @endif

    <!-- Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f2f9f5',
                            100: '#e1f2e8',
                            200: '#c5e5d3',
                            300: '#99d0b3',
                            400: '#67b38a',
                            500: '#41966a',
                            600: '#307a55',
                            700: '#276246',
                            800: '#005a32', // Nhã Nam Green
                            900: '#1c4232',
                        },
                        accent: {
                            500: '#d91c22', // Nhã Nam Red
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'Be Vietnam Pro', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        body {
            font-size: 14px;
            color: #374151;
            line-height: 1.6;
        }

        .header-top {
            height: 36px;
        }

        .header-main {
            height: 72px;
        }

        .header-nav {
            height: 44px;
        }

        .nav-link {
            font-size: 13px;
            font-weight: 600;
            color: #4b5563;
            transition: color 0.2s;
        }

        .nav-link:hover {
            color: #005a32;
        }

        .btn-compact {
            padding: 0.5rem 1rem;
            font-size: 13px;
            font-weight: 600;
            border-radius: 6px;
        }

        .input-compact {
            padding: 0.5rem 1rem;
            font-size: 13px;
            border-radius: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f9fafb;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 10px;
        }

        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .cart-dropdown {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            width: 320px;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            z-index: 50;
        }

        .group:hover .cart-dropdown {
            display: block;
        }
    </style>

    @yield('styles')
</head>

<body class="bg-white font-sans text-slate-900 antialiased">
    <!-- Header -->
    <header class="bg-white sticky top-0 z-50 border-b border-gray-200">
        <!-- Top Bar (Hidden on Mobile) -->
        <div class="hidden md:block bg-gray-50 border-b border-gray-200 py-2">
            <div
                class="max-w-7xl mx-auto px-4 lg:px-8 flex justify-between items-center text-[12px] font-medium text-gray-500">
                <div class="flex gap-6">
                    <a href="{{ route('pages.stores') }}" class="hover:text-primary-800">Hệ thống cửa hàng</a>
                    <a href="{{ route('pages.about') }}" class="hover:text-primary-800">Giới thiệu</a>
                    <a href="{{ route('contact.index') }}" class="hover:text-primary-800">Liên hệ</a>
                </div>
                <div class="flex gap-6 items-center">
                    <span class="text-primary-800 font-bold italic">Miễn phí vận chuyển cho đơn hàng từ 500k</span>
                    @guest
                        <a href="{{ route('login') }}" class="hover:text-primary-800">Đăng nhập</a>
                        <span class="text-gray-300">|</span>
                        <a href="{{ route('register') }}" class="hover:text-primary-800">Đăng ký</a>
                    @else
                        <span class="text-gray-900 font-semibold uppercase">{{ Auth::user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="hover:text-red-600 ml-2">Đăng xuất</button>
                        </form>
                    @endguest
                </div>
            </div>
        </div>

        <!-- Main Bar -->
        <div class="max-w-7xl mx-auto px-4 lg:px-8 flex items-center justify-between h-[64px] gap-8">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                @if(isset($settings['site_logo']) && $settings['site_logo'])
                    <div class="h-10 w-10 flex items-center justify-center overflow-hidden rounded-lg">
                        <img src="{{ asset('storage/' . $settings['site_logo']) }}" alt="Logo" class="max-h-full max-w-full object-contain">
                    </div>
                @else
                    <div class="bg-primary-800 p-2 rounded-lg">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                            </path>
                        </svg>
                    </div>
                @endif
                <span class="text-xl font-extrabold tracking-tight text-gray-900 uppercase">{{ $settings['site_name'] ?? 'Tri Thức Books' }}</span>
            </a>

            <!-- Search -->
            <div class="flex-1 max-w-xl">
                <form action="{{ route('books.index') }}" method="GET" class="relative group">
                    <input type="text" name="tim-kiem" value="{{ request('tim-kiem') }}"
                        placeholder="Tìm kiếm sách, tác giả..."
                        class="w-full bg-gray-50 border border-gray-200 rounded-lg pl-12 pr-4 py-2 text-[13px] outline-none focus:ring-2 focus:ring-primary-800/20 focus:border-primary-800 focus:bg-white transition-all placeholder:text-gray-400 font-medium">
                    <div
                        class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-primary-800 transition-colors">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </form>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-6">
                <a href="{{ route('wishlist.index') }}"
                    class="relative text-gray-600 hover:text-primary-800 transition-colors hidden sm:block">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                        </path>
                    </svg>
                </a>

                <div class="relative group">
                    <a href="{{ route('cart.index') }}"
                        class="relative text-gray-600 hover:text-primary-800 transition-colors">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        <span id="cart-count"
                            class="absolute -top-1.5 -right-1.5 bg-accent-500 text-white text-[8px] font-bold h-3.5 w-3.5 flex items-center justify-center rounded-full border border-white">
                            {{ session('cart') ? array_sum(array_column(session('cart'), 'quantity')) : 0 }}
                        </span>
                    </a>
                    <div class="cart-dropdown overflow-hidden">
                        <div id="mini-cart-container">
                            @include('components.mini-cart', ['cart' => session('cart', [])])
                        </div>
                    </div>
                </div>

                @auth
                    <div class="relative group">
                        <button class="flex items-center gap-2 hover:opacity-80 transition-opacity">
                            <div
                                class="h-8 w-8 rounded-full bg-primary-800 flex items-center justify-center text-white font-bold text-xs uppercase shadow-sm">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                        </button>
                        <!-- User Dropdown Menu -->
                        <div class="absolute right-0 top-full mt-2 w-48 bg-white border border-gray-100 rounded-lg shadow-xl py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                            <a href="{{ route('profile.dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-[12px] font-bold text-gray-700 hover:bg-gray-50 hover:text-primary-800 transition-colors uppercase tracking-wider">
                                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                Bảng điều khiển
                            </a>
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2 text-[12px] font-bold text-gray-700 hover:bg-gray-50 hover:text-primary-800 transition-colors uppercase tracking-wider">
                                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                Cấu hình tài khoản
                            </a>
                            <a href="{{ route('orders.index') }}" class="flex items-center gap-2 px-4 py-2 text-[12px] font-bold text-gray-700 hover:bg-gray-50 hover:text-primary-800 transition-colors uppercase tracking-wider">
                                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                Đơn hàng của tôi
                            </a>
                            <a href="{{ route('wishlist.index') }}" class="flex items-center gap-2 px-4 py-2 text-[12px] font-bold text-gray-700 hover:bg-gray-50 hover:text-primary-800 transition-colors uppercase tracking-wider">
                                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                Yêu thích
                            </a>
                            <div class="border-t border-gray-100 my-1"></div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-[12px] font-bold text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors uppercase tracking-wider text-left">
                                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                    Đăng xuất
                                </button>
                            </form>
                        </div>
                    </div>
                @endauth
            </div>
        </div>

        <!-- Navigation Bar -->
        <div class="bg-white border-t border-gray-100 hidden md:block">
            <div class="max-w-7xl mx-auto px-4 lg:px-8 flex gap-8 h-[36px]">
                <a href="{{ route('home') }}"
                    class="text-[11px] font-bold text-gray-700 hover:text-primary-800 flex items-center {{ request()->routeIs('home') ? 'text-primary-800 border-b-2 border-primary-800' : '' }} uppercase tracking-widest">TRANG
                    CHỦ</a>
                <div class="relative group h-full">
                    <button
                        class="text-[11px] font-bold text-gray-700 hover:text-primary-800 h-full flex items-center gap-1 uppercase tracking-widest">
                        DANH MỤC
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>
                    <div
                        class="absolute top-full left-0 bg-white border border-gray-100 shadow-2xl w-72 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50 rounded-b-lg py-2">
                        @foreach(\App\Models\Category::whereNull('parent_id')->get() as $cat)
                            <a href="{{ route('books.category', $cat->slug) }}"
                                class="flex items-center gap-3 px-4 py-2 hover:bg-gray-50 group/item transition-colors">
                                <div
                                    class="h-8 w-8 rounded bg-gray-100 flex items-center justify-center overflow-hidden flex-shrink-0">
                                    @if($cat->icon_url)
                                        <img src="{{ asset('storage/' . $cat->icon_url) }}" alt="{{ $cat->name }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <svg class="h-4 w-4 text-gray-400 group-hover/item:text-primary-800" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                            </path>
                                        </svg>
                                    @endif
                                </div>
                                <span
                                    class="text-[13px] font-bold text-gray-700 group-hover/item:text-primary-800 transition-colors">{{ $cat->name }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
                <a href="{{ route('books.index', ['sap-xep' => 'moi-nhat']) }}"
                    class="text-[11px] font-bold text-gray-700 hover:text-primary-800 flex items-center uppercase tracking-widest">SÁCH
                    MỚI</a>
                <a href="{{ route('books.index', ['khuyen-mai' => 1]) }}"
                    class="text-[11px] font-bold text-red-600 hover:text-red-700 flex items-center uppercase tracking-widest">KHUYẾN
                    MÃI</a>
                <a href="{{ route('news.index') }}"
                    class="text-[11px] font-bold text-gray-700 hover:text-primary-800 flex items-center uppercase tracking-widest">TIN
                    TỨC</a>
                <a href="{{ route('promotions.index') }}"
                    class="text-[11px] font-bold text-gray-700 hover:text-primary-800 flex items-center uppercase tracking-widest">MÃ
                    GIẢM GIÁ</a>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <!-- Toast Notifications -->
    <div id="toast-container" class="fixed bottom-8 left-8 z-[110] flex flex-col gap-4"></div>

    <!-- Footer -->
    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-16 text-[13px]">
        <div class="mx-auto max-w-7xl px-4 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
                <div class="col-span-1 md:col-span-1">
                    <a href="{{ route('home') }}" class="inline-block mb-6">
                        <span class="text-[22px] font-black tracking-tighter text-white uppercase italic">Tri Thức<span
                                class="text-gray-400">Books</span></span>
                    </a>
                    <p class="text-gray-400 text-[12px] leading-relaxed font-bold">
                        Tri Thức Books - Khơi nguồn cảm hứng, kết nối tri thức. Địa chỉ tin cậy của những người yêu
                        sách.
                    </p>
                </div>
                <div>
                    <h4 class="text-white text-[12px] font-bold mb-6 uppercase tracking-widest">Hỗ trợ khách hàng</h4>
                    <ul class="space-y-3 text-[12px]">
                        <li><a href="#"
                                class="text-gray-400 hover:text-white transition-colors font-bold uppercase tracking-tight">Hướng
                                dẫn đặt hàng</a></li>
                        <li><a href="#"
                                class="text-gray-400 hover:text-white transition-colors font-bold uppercase tracking-tight">Chính
                                sách vận chuyển</a></li>
                        <li><a href="#"
                                class="text-gray-400 hover:text-white transition-colors font-bold uppercase tracking-tight">Chính
                                sách đổi trả</a></li>
                        <li><a href="#"
                                class="text-gray-400 hover:text-white transition-colors font-bold uppercase tracking-tight">Câu
                                hỏi thường gặp</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white text-[12px] font-bold mb-6 uppercase tracking-widest">Về Tri Thức Books</h4>
                    <ul class="space-y-3 text-[12px]">
                        <li><a href="{{ route('pages.about') }}"
                                class="text-gray-400 hover:text-white transition-colors font-bold uppercase tracking-tight">Giới
                                thiệu cửa hàng</a></li>
                        <li><a href="{{ route('pages.stores') }}"
                                class="text-gray-400 hover:text-white transition-colors font-bold uppercase tracking-tight">Hệ
                                thống chi nhánh</a></li>
                        <li><a href="{{ route('contact.index') }}"
                                class="text-gray-400 hover:text-white transition-colors font-bold uppercase tracking-tight">Liên
                                hệ với chúng tôi</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white text-[12px] font-bold mb-6 uppercase tracking-widest">Theo dõi chúng tôi</h4>
                    <div class="flex gap-3">
                        @if($settings['facebook_url'])
                            <a href="{{ $settings['facebook_url'] }}"
                                class="h-8 w-8 bg-gray-800 rounded flex items-center justify-center hover:bg-primary-800 transition-all text-white border border-gray-700">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                                </svg>
                            </a>
                        @endif
                        @if($settings['instagram_url'])
                            <a href="{{ $settings['instagram_url'] }}"
                                class="h-8 w-8 bg-gray-800 rounded flex items-center justify-center hover:bg-primary-800 transition-all text-white border border-gray-700">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                    <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            <div class="flex flex-col md:flex-row justify-between items-center gap-4 pt-8 border-t border-gray-800">
                <p class="text-gray-500 text-[11px] font-bold uppercase tracking-tight">© {{ date('Y') }} Tri Thức
                    Books. Redesign by HIEU.</p>
                <div class="flex gap-6 text-gray-500 text-[11px] font-bold uppercase tracking-tight">
                    <a href="#" class="hover:text-white transition-colors">Điều khoản</a>
                    <a href="#" class="hover:text-white transition-colors">Bảo mật</a>
                    <a href="#" class="hover:text-white transition-colors">Sơ đồ trang</a>
                </div>
            </div>
        </div>
    </footer>

    @yield('scripts')

    <script>
        function addToCart(bookId, quantity = 1, redirect = false) {
            fetch('{{ route("cart.add") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ book_id: bookId, quantity: quantity })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        if (redirect) {
                            window.location.href = '{{ route("checkout.index") }}';
                            return;
                        }
                        // Update count
                        document.getElementById('cart-count').innerText = data.cart_count;
                        // Update mini cart
                        document.getElementById('mini-cart-container').innerHTML = data.mini_cart_html;
                        // Show toast
                        showToast(data.message, 'success');
                    } else {
                        showToast(data.message || 'Có lỗi xảy ra!', 'error');
                    }
                });
        }

        function removeFromCart(bookId) {
            fetch('/cart/remove/' + bookId, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('cart-count').innerText = data.cart_count;
                        document.getElementById('mini-cart-container').innerHTML = data.mini_cart_html;
                        showToast('Đã xóa khỏi giỏ hàng', 'success');
                        if (window.location.pathname === '/cart') {
                            window.location.reload();
                        }
                    }
                });
        }

        function toggleWishlist(bookId, btn) {
            fetch('{{ route("wishlist.toggle") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ book_id: bookId })
            })
                .then(response => {
                    if (response.status === 401) {
                        window.location.href = '{{ route("login") }}';
                        return;
                    }
                    return response.json();
                })
                .then(data => {
                    if (data && data.success) {
                        const svg = btn.querySelector('svg');
                        if (data.action === 'added') {
                            svg.classList.add('fill-primary-800', 'text-primary-800');
                            showToast('Đã thêm vào yêu thích', 'success');
                        } else {
                            svg.classList.remove('fill-primary-800', 'text-primary-800');
                            showToast('Đã xóa khỏi yêu thích', 'success');
                        }
                    }
                });
        }

        function toggleWishlistCard(bookId, btn) {
            fetch('{{ route('wishlist.toggle') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ book_id: bookId })
            })
                .then(response => {
                    if (response.status === 401) {
                        window.location.href = '{{ route('login') }}';
                        return;
                    }
                    return response.json();
                })
                .then(data => {
                    if (data && data.success) {
                        const svg = btn.querySelector('svg');
                        if (data.action === 'added') {
                            btn.classList.remove('text-slate-600');
                            btn.classList.add('text-primary-800');
                            svg.classList.add('fill-current');
                            showToast('Đã thêm vào yêu thích', 'success');
                        } else {
                            btn.classList.add('text-slate-600');
                            btn.classList.remove('text-primary-800');
                            svg.classList.remove('fill-current');
                            showToast('Đã xóa khỏi yêu thích', 'success');
                        }
                    }
                });
        }

        // Toast System Logic
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            const bgColor = type === 'success' ? 'bg-primary-800' : 'bg-red-500';
            const icon = type === 'success'
                ? '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>'
                : '<svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>';

            toast.className = `${bgColor} text-white px-5 py-3 rounded border border-white/10 shadow-lg flex items-center gap-3 animate-slide-in-left min-w-[280px] z-[9999]`;
            toast.innerHTML = `
                <div class="bg-white/20 p-1.5 rounded">${icon}</div>
                <span class="text-[11px] font-bold uppercase tracking-tight">${message}</span>
            `;

            container.appendChild(toast);

            setTimeout(() => {
                toast.classList.add('animate-slide-out-left');
                setTimeout(() => toast.remove(), 500);
            }, 3000);
        }
    </script>

    <!-- Floating FAQ Chatbot Widget -->
    <!-- Chat Button -->
    <button id="faq-chat-toggle" class="fixed bottom-6 right-6 z-[100] h-14 w-14 bg-gradient-to-tr from-primary-700 to-primary-800 rounded-full flex items-center justify-center shadow-2xl hover:scale-105 active:scale-95 transition-all text-white group">
        <span class="absolute -top-1 -right-1 flex h-3 w-3">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-accent-500 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-3 w-3 bg-accent-500"></span>
        </span>
        <!-- Chat icon -->
        <svg class="h-6 w-6 transition-transform group-hover:rotate-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
        </svg>
    </button>

    <!-- Chat Window -->
    <div id="faq-chat-window" class="fixed bottom-24 right-6 z-[100] w-96 max-w-[calc(100vw-3rem)] h-[500px] bg-white rounded-2xl shadow-2xl border border-gray-100 flex flex-col overflow-hidden opacity-0 scale-95 pointer-events-none transition-all duration-300 transform origin-bottom-right">
        <!-- Header -->
        <div class="bg-gradient-to-r from-primary-800 to-primary-900 p-4 text-white flex items-center justify-between shadow-md">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 bg-white/10 rounded-xl flex items-center justify-center text-xl border border-white/20">
                    💬
                </div>
                <div>
                    <h4 class="font-bold text-sm leading-tight">Trợ lý {{ $settings['site_name'] ?? 'Tri Thức Books' }}</h4>
                    <div class="flex items-center gap-1.5 mt-0.5">
                        <span class="h-2 w-2 rounded-full bg-green-400 animate-pulse"></span>
                        <span class="text-[10px] text-gray-200">Hỗ trợ tự động</span>
                    </div>
                </div>
            </div>
            <button id="faq-chat-close" class="text-white/80 hover:text-white transition-colors p-1 hover:bg-white/10 rounded-lg">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Messages Body -->
        <div id="faq-chat-messages" class="flex-1 p-4 overflow-y-auto space-y-4 bg-gray-50/50 flex flex-col">
            <!-- Messages will go here -->
        </div>

        <!-- Typing Indicator -->
        <div id="faq-chat-typing" class="px-4 py-2 bg-gray-50/50 hidden">
            <div class="flex items-center gap-2">
                <div class="bg-white px-3 py-2 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-1 w-14 justify-center">
                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0ms"></span>
                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 150ms"></span>
                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 300ms"></span>
                </div>
            </div>
        </div>

        <!-- Footer Input -->
        <form id="faq-chat-form" class="p-3 bg-white border-t border-gray-100 flex items-center gap-2" onsubmit="handleFaqChatSubmit(event)">
            <input type="text" id="faq-chat-input" placeholder="Nhập câu hỏi hoặc từ khóa..." class="flex-1 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-xs outline-none focus:bg-white focus:border-primary-800 transition-all font-medium">
            <button type="submit" class="h-9 w-9 bg-primary-800 hover:bg-primary-700 active:scale-95 transition-all text-white flex items-center justify-center rounded-xl shadow-md flex-shrink-0">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
            </button>
        </form>
    </div>

    <script>
        let faqsList = [];
        let chatbotInitialized = false;

        // Fetch FAQs
        fetch('{{ route("api.faqs") }}')
            .then(res => res.json())
            .then(data => {
                faqsList = data;
            })
            .catch(err => console.error("Error loading FAQs:", err));

        const chatToggle = document.getElementById('faq-chat-toggle');
        const chatWindow = document.getElementById('faq-chat-window');
        const chatClose = document.getElementById('faq-chat-close');
        const chatMessages = document.getElementById('faq-chat-messages');
        const chatInput = document.getElementById('faq-chat-input');
        const chatTyping = document.getElementById('faq-chat-typing');

        chatToggle.addEventListener('click', () => {
            const isOpen = !chatWindow.classList.contains('opacity-0');
            if (isOpen) {
                chatWindow.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
            } else {
                chatWindow.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
                if (!chatbotInitialized) {
                    initFaqChatbot();
                }
            }
        });

        chatClose.addEventListener('click', () => {
            chatWindow.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
        });

        function initFaqChatbot() {
            chatbotInitialized = true;
            // Welcome message
            addBotMessage("Xin chào! Tôi là trợ lý hỗ trợ tự động của {{ $settings['site_name'] ?? 'Tri Thức Books' }}. Rất vui được hỗ trợ bạn. Bạn cần giúp gì về các chủ đề sau?");
            showMainFaqOptions();
        }

        function showMainFaqOptions() {
            if (faqsList.length === 0) {
                setTimeout(() => {
                    addBotMessage("Hiện tại kịch bản trả lời tự động đang được chuẩn bị. Bạn vui lòng liên hệ hotline ở cuối trang để được giải đáp nhanh nhất nhé!");
                }, 400);
                return;
            }

            const options = faqsList.slice(0, 5).map(faq => ({
                text: faq.question,
                action: () => handleSelectFaq(faq.id)
            }));
            
            addOptions(options);
        }

        function addBotMessage(text) {
            const msg = document.createElement('div');
            msg.className = "bg-white text-gray-800 text-xs px-4 py-3 rounded-2xl shadow-sm border border-gray-100 max-w-[85%] self-start leading-relaxed whitespace-pre-line break-words mb-2";
            msg.textContent = text;
            chatMessages.appendChild(msg);
            scrollToBottom();
        }

        function addUserMessage(text) {
            const msg = document.createElement('div');
            msg.className = "bg-primary-800 text-white text-xs px-4 py-3 rounded-2xl shadow-md max-w-[85%] self-end leading-relaxed break-words mb-2";
            msg.textContent = text;
            chatMessages.appendChild(msg);
            scrollToBottom();
        }

        function addOptions(options) {
            const optContainer = document.createElement('div');
            optContainer.className = "flex flex-col gap-1.5 my-2 w-[85%] self-start";
            
            options.forEach(opt => {
                const btn = document.createElement('button');
                btn.className = "text-left text-xs bg-white hover:bg-primary-50 text-primary-800 font-semibold border border-primary-100 rounded-xl px-4 py-2.5 transition-all shadow-sm hover:shadow active:scale-[0.98] leading-tight";
                btn.textContent = opt.text;
                btn.onclick = () => {
                    optContainer.remove();
                    opt.action();
                };
                optContainer.appendChild(btn);
            });

            chatMessages.appendChild(optContainer);
            scrollToBottom();
        }

        function showTypingIndicator(duration = 600, callback) {
            chatTyping.classList.remove('hidden');
            scrollToBottom();
            setTimeout(() => {
                chatTyping.classList.add('hidden');
                callback();
            }, duration);
        }

        function handleSelectFaq(faqId) {
            const faq = faqsList.find(f => f.id === faqId);
            if (!faq) return;

            addUserMessage(faq.question);
            
            showTypingIndicator(600, () => {
                addBotMessage(faq.answer);
                
                // Show options to go back or select other
                setTimeout(() => {
                    addOptions([
                        { text: "Quay lại danh mục câu hỏi chính", action: showMainFaqOptions },
                        { text: "Tôi muốn đặt câu hỏi khác", action: () => {
                            addBotMessage("Bạn vui lòng gõ câu hỏi hoặc từ khóa vào khung chat bên dưới để tôi tìm kiếm nhé!");
                        }}
                    ]);
                }, 200);
            });
        }

        function handleFaqChatSubmit(e) {
            e.preventDefault();
            const text = chatInput.value.trim();
            if (!text) return;

            chatInput.value = '';
            addUserMessage(text);

            showTypingIndicator(800, () => {
                const query = text.toLowerCase();
                
                // Search strategy
                let matches = [];
                faqsList.forEach(faq => {
                    // Check keyword matches
                    let keywordMatch = false;
                    if (faq.keywords) {
                        const keywords = faq.keywords.split(',').map(k => k.trim().toLowerCase());
                        keywordMatch = keywords.some(k => query.includes(k) || k.includes(query));
                    }
                    
                    // Check question content matches
                    const questionMatch = faq.question.toLowerCase().includes(query);
                    const answerMatch = faq.answer.toLowerCase().includes(query);

                    if (keywordMatch || questionMatch) {
                        matches.push({ faq, score: keywordMatch ? 3 : 2 });
                    } else if (answerMatch) {
                        matches.push({ faq, score: 1 });
                    }
                });

                // Sort by score
                matches.sort((a, b) => b.score - a.score);

                if (matches.length === 1) {
                    addBotMessage(matches[0].faq.answer);
                    addOptions([{ text: "Quay lại câu hỏi thường gặp", action: showMainFaqOptions }]);
                } else if (matches.length > 1) {
                    addBotMessage("Tôi tìm thấy một số câu hỏi có thể liên quan đến ý của bạn:");
                    const options = matches.slice(0, 4).map(m => ({
                        text: m.faq.question,
                        action: () => handleSelectFaq(m.faq.id)
                    }));
                    options.push({ text: "Quay lại câu hỏi thường gặp", action: showMainFaqOptions });
                    addOptions(options);
                } else {
                    addBotMessage("Xin lỗi, tôi chưa tìm thấy câu trả lời chính xác cho câu hỏi này. Bạn hãy thử nhập từ khóa ngắn hơn hoặc tham khảo các câu hỏi thường gặp:");
                    showMainFaqOptions();
                }
            });
        }

        function scrollToBottom() {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
    </script>
    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                showToast("{{ session('success') }}", 'success');
            });
        </script>
    @endif
    @if(session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                showToast("{!! addslashes(session('error')) !!}", 'error');
            });
        </script>
    @endif
</body>

</html>