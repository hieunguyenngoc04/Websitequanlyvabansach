@extends('layouts.client')

@section('title', 'Tra cứu đơn hàng - Tri Thức Books')

@section('content')
<div class="bg-gray-50 py-20 min-h-[70vh] flex items-center">
    <div class="max-w-7xl mx-auto px-4 lg:px-8 w-full">
        <div class="max-w-[450px] mx-auto">
            <div class="bg-white rounded border border-gray-200 p-10 shadow-sm">
                <div class="text-center mb-8">
                    <div class="bg-primary-50 h-16 w-16 rounded-full flex items-center justify-center mx-auto mb-4 border border-primary-100">
                        <svg class="h-8 w-8 text-primary-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <h2 class="text-[18px] font-extrabold text-gray-900 uppercase tracking-tight">Tra cứu đơn hàng</h2>
                    <p class="text-gray-400 text-[11px] font-bold uppercase tracking-widest mt-2">Theo dõi hành trình tri thức của bạn</p>
                </div>

                @if(session('error'))
                    <div class="mb-6 p-3 bg-red-50 border border-red-100 text-red-600 text-[11px] font-bold uppercase tracking-tight rounded">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('orders.track') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label for="order_code" class="block text-[11px] font-bold text-gray-500 uppercase tracking-tight mb-1.5">Mã đơn hàng</label>
                        <input type="text" name="order_code" id="order_code" required
                            class="block w-full px-4 py-2.5 bg-white border border-gray-200 rounded focus:ring-1 focus:ring-primary-800 focus:border-primary-800 transition-all outline-none font-bold text-[13px] text-gray-900 placeholder:text-gray-300" placeholder="ORD-ABC123XYZ">
                    </div>

                    <div>
                        <label for="phone" class="block text-[11px] font-bold text-gray-500 uppercase tracking-tight mb-1.5">Số điện thoại đặt hàng</label>
                        <input type="text" name="phone" id="phone" required
                            class="block w-full px-4 py-2.5 bg-white border border-gray-200 rounded focus:ring-1 focus:ring-primary-800 focus:border-primary-800 transition-all outline-none font-bold text-[13px] text-gray-900 placeholder:text-gray-300" placeholder="0123 456 789">
                    </div>

                    <button type="submit" class="w-full bg-primary-800 text-white font-bold py-3.5 rounded hover:bg-primary-900 transition-all uppercase text-[12px] tracking-wider shadow-sm shadow-primary-800/10">
                        Tìm kiếm ngay
                    </button>
                </form>
            </div>
            
            <div class="mt-8 flex justify-center gap-6">
                <a href="{{ route('login') }}" class="text-[11px] font-bold text-gray-400 uppercase tracking-widest hover:text-primary-800 transition-all">Đăng nhập tài khoản</a>
                <a href="{{ route('books.index') }}" class="text-[11px] font-bold text-gray-400 uppercase tracking-widest hover:text-primary-800 transition-all">Về cửa hàng</a>
            </div>
        </div>
    </div>
</div>
@endsection
