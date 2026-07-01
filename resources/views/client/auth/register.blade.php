@extends('layouts.client')

@section('title', 'Đăng ký thành viên - Tri Thức Books')

@section('content')
<div class="bg-gray-50 py-20 min-h-[80vh] flex items-center">
    <div class="max-w-7xl mx-auto px-4 lg:px-8 w-full">
        <div class="max-w-[450px] mx-auto">
            <div class="bg-white rounded border border-gray-200 p-8 shadow-sm">
                <div class="text-center mb-8">
                    <h1 class="text-[20px] font-extrabold text-gray-900 uppercase tracking-tight mb-2">Đăng ký thành viên</h1>
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest">Gia nhập cộng đồng tri thức</p>
                </div>

                @if($errors->any())
                    <div class="mb-6 p-3 bg-red-50 border border-red-100 text-red-600 text-[11px] font-bold uppercase tracking-tight rounded">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('register.submit') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label for="name" class="block text-[11px] font-bold text-gray-500 uppercase tracking-tight mb-1.5">Họ và tên</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                            class="block w-full px-4 py-2.5 bg-white border border-gray-200 rounded focus:ring-1 focus:ring-primary-800 focus:border-primary-800 transition-all outline-none font-bold text-[13px] text-gray-900 placeholder:text-gray-300" placeholder="Nguyễn Văn A">
                    </div>

                    <div>
                        <label for="email" class="block text-[11px] font-bold text-gray-500 uppercase tracking-tight mb-1.5">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                            class="block w-full px-4 py-2.5 bg-white border border-gray-200 rounded focus:ring-1 focus:ring-primary-800 focus:border-primary-800 transition-all outline-none font-bold text-[13px] text-gray-900 placeholder:text-gray-300" placeholder="example@email.com">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-[11px] font-bold text-gray-500 uppercase tracking-tight mb-1.5">Mật khẩu</label>
                            <input type="password" name="password" id="password" required
                                class="block w-full px-4 py-2.5 bg-white border border-gray-200 rounded focus:ring-1 focus:ring-primary-800 focus:border-primary-800 transition-all outline-none font-bold text-[13px] text-gray-900 placeholder:text-gray-300" placeholder="••••••••">
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-[11px] font-bold text-gray-500 uppercase tracking-tight mb-1.5">Xác nhận lại</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" required
                                class="block w-full px-4 py-2.5 bg-white border border-gray-200 rounded focus:ring-1 focus:ring-primary-800 focus:border-primary-800 transition-all outline-none font-bold text-[13px] text-gray-900 placeholder:text-gray-300" placeholder="••••••••">
                        </div>
                    </div>

                    <div class="flex items-start">
                        <input type="checkbox" id="terms" required class="mt-0.5 h-3.5 w-3.5 text-primary-800 focus:ring-primary-800 border-gray-300 rounded">
                        <label for="terms" class="ml-2 block text-[11px] font-bold text-gray-400 uppercase tracking-tight cursor-pointer leading-tight">
                            Tôi đồng ý với các <a href="#" class="text-primary-800 underline">điều khoản</a> và <a href="#" class="text-primary-800 underline">chính sách</a> của cửa hàng.
                        </label>
                    </div>

                    <button type="submit" class="w-full bg-primary-800 text-white font-bold py-3 rounded hover:bg-primary-900 transition-all uppercase text-[12px] tracking-wider shadow-sm shadow-primary-800/10">
                        Hoàn tất đăng ký
                    </button>
                </form>

                <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-tight mb-3">Đã là thành viên?</p>
                    <a href="{{ route('login') }}" class="text-[11px] font-bold text-primary-800 uppercase tracking-widest hover:underline transition-all">Đăng nhập ngay</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
