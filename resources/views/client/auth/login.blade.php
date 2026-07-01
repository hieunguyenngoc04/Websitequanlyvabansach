@extends('layouts.client')

@section('title', 'Đăng nhập - Tri Thức Books')

@section('content')
<div class="bg-gray-50 py-20 min-h-[70vh] flex items-center">
    <div class="max-w-7xl mx-auto px-4 lg:px-8 w-full">
        <div class="max-w-[400px] mx-auto">
            <div class="bg-white rounded border border-gray-200 p-8 shadow-sm">
                <div class="text-center mb-8">
                    <h1 class="text-[20px] font-extrabold text-gray-900 uppercase tracking-tight mb-2">Đăng nhập</h1>
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest">Tiếp tục hành trình tri thức</p>
                </div>

                @if($errors->any())
                    <div class="mb-6 p-3 bg-red-50 border border-red-100 text-red-600 text-[11px] font-bold uppercase tracking-tight rounded">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.submit') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label for="email" class="block text-[11px] font-bold text-gray-500 uppercase tracking-tight mb-1.5">Email của bạn</label>
                        <input type="email" name="email" id="email" required
                            class="block w-full px-4 py-2.5 bg-white border border-gray-200 rounded focus:ring-1 focus:ring-primary-800 focus:border-primary-800 transition-all outline-none font-bold text-[13px] text-gray-900 placeholder:text-gray-300" placeholder="example@email.com">
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label for="password" class="block text-[11px] font-bold text-gray-500 uppercase tracking-tight">Mật khẩu</label>
                            <a href="#" class="text-[10px] font-bold text-primary-800 uppercase tracking-tight hover:underline">Quên mật khẩu?</a>
                        </div>
                        <input type="password" name="password" id="password" required
                            class="block w-full px-4 py-2.5 bg-white border border-gray-200 rounded focus:ring-1 focus:ring-primary-800 focus:border-primary-800 transition-all outline-none font-bold text-[13px] text-gray-900 placeholder:text-gray-300" placeholder="••••••••">
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" name="remember" id="remember" class="h-3.5 w-3.5 text-primary-800 focus:ring-primary-800 border-gray-300 rounded">
                        <label for="remember" class="ml-2 block text-[11px] font-bold text-gray-400 uppercase tracking-tight cursor-pointer">Ghi nhớ đăng nhập</label>
                    </div>

                    <button type="submit" class="w-full bg-primary-800 text-white font-bold py-3 rounded hover:bg-primary-900 transition-all uppercase text-[12px] tracking-wider shadow-sm shadow-primary-800/10">
                        Đăng nhập ngay
                    </button>
                </form>

                <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-tight mb-3">Chưa có tài khoản?</p>
                    <a href="{{ route('register') }}" class="text-[11px] font-bold text-primary-800 uppercase tracking-widest hover:underline transition-all">Đăng ký thành viên mới</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
