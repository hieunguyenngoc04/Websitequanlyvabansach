@php
    $user = auth()->user();
@endphp
<div class="lg:col-span-1">
    <div class="bg-white rounded border border-gray-200 p-6 sticky top-32">
        <div class="text-center mb-6">
            <div class="h-16 w-16 bg-primary-50 rounded-full flex items-center justify-center mx-auto mb-3 border border-primary-100">
                <span class="text-xl font-bold text-primary-800">{{ substr($user->name, 0, 1) }}</span>
            </div>
            <h2 class="text-[14px] font-extrabold text-gray-900 uppercase tracking-tight leading-tight">{{ $user->name }}</h2>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">Độc giả thân thiết</p>
        </div>
        
        <nav class="space-y-1">
            <a href="{{ route('profile.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded font-bold text-[11px] uppercase tracking-wider transition-all {{ request()->routeIs('profile.dashboard') ? 'bg-primary-800 text-white' : 'text-gray-500 hover:text-primary-800 hover:bg-gray-50' }}">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Bảng điều khiển
            </a>
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2.5 rounded font-bold text-[11px] uppercase tracking-wider transition-all {{ request()->routeIs('profile.edit') ? 'bg-primary-800 text-white' : 'text-gray-500 hover:text-primary-800 hover:bg-gray-50' }}">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                Thông tin cá nhân
            </a>
            <a href="{{ route('orders.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded font-bold text-[11px] uppercase tracking-wider transition-all {{ request()->routeIs('orders.*') ? 'bg-primary-800 text-white' : 'text-gray-500 hover:text-primary-800 hover:bg-gray-50' }}">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                Đơn hàng của tôi
            </a>
            <a href="{{ route('wishlist.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded font-bold text-[11px] uppercase tracking-wider transition-all {{ request()->routeIs('wishlist.index') ? 'bg-primary-800 text-white' : 'text-gray-500 hover:text-primary-800 hover:bg-gray-50' }}">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                Danh sách yêu thích
            </a>
            <form action="{{ route('logout') }}" method="POST" class="mt-4 border-t border-gray-100 pt-4">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded font-bold text-[11px] uppercase tracking-wider transition-all text-left">
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Đăng xuất
                </button>
            </form>
        </nav>
    </div>
</div>
