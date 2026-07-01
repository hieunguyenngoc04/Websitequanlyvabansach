@extends('layouts.client')

@section('title', 'Thông tin cá nhân - Tri Thức Books')

@section('content')
<!-- Compact Page Header -->
<div class="bg-gray-100 border-b border-gray-200 py-8">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        <h1 class="text-2xl font-extrabold text-gray-900 uppercase tracking-tight">Hồ sơ cá nhân</h1>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-10">
        <!-- Profile Sidebar -->
        @include('client.profile.sidebar')

        <!-- Profile Content -->
        <div class="lg:col-span-3 space-y-8">
            @if(session('success'))
                <div class="p-4 bg-green-50 border border-green-100 text-green-700 text-[11px] font-bold uppercase tracking-tight rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded border border-gray-200 p-8">
                <h3 class="text-[12px] font-extrabold text-gray-900 mb-8 border-b border-gray-200 pb-2 uppercase tracking-widest inline-block">Cập nhật thông tin</h3>
                
                <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-[11px] font-bold text-gray-500 uppercase tracking-tight mb-1.5">Họ và tên</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                                class="block w-full px-4 py-2.5 bg-white border border-gray-200 rounded focus:ring-1 focus:ring-primary-800 focus:border-primary-800 transition-all outline-none font-bold text-[13px] text-gray-900">
                        </div>
                        <div>
                            <label for="email" class="block text-[11px] font-bold text-gray-500 uppercase tracking-tight mb-1.5">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                                class="block w-full px-4 py-2.5 bg-white border border-gray-200 rounded focus:ring-1 focus:ring-primary-800 focus:border-primary-800 transition-all outline-none font-bold text-[13px] text-gray-900">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="phone" class="block text-[11px] font-bold text-gray-500 uppercase tracking-tight mb-1.5">Số điện thoại</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}"
                                class="block w-full px-4 py-2.5 bg-white border border-gray-200 rounded focus:ring-1 focus:ring-primary-800 focus:border-primary-800 transition-all outline-none font-bold text-[13px] text-gray-900">
                            @error('phone') <p class="mt-1 text-[10px] font-bold text-red-500">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="address" class="block text-[11px] font-bold text-gray-500 uppercase tracking-tight mb-1.5">Địa chỉ mặc định</label>
                            <input type="text" name="address" id="address" value="{{ old('address', $user->address) }}"
                                class="block w-full px-4 py-2.5 bg-white border border-gray-200 rounded focus:ring-1 focus:ring-primary-800 focus:border-primary-800 transition-all outline-none font-bold text-[13px] text-gray-900">
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="bg-primary-800 text-white font-bold px-8 py-3 rounded hover:bg-primary-900 transition-all uppercase text-[11px] tracking-wider">
                            Lưu thay đổi
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded border border-gray-200 p-8">
                <h3 class="text-[12px] font-extrabold text-gray-900 mb-8 border-b border-gray-200 pb-2 uppercase tracking-widest inline-block">Đổi mật khẩu</h3>
                
                <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label for="current_password" class="block text-[11px] font-bold text-gray-500 uppercase tracking-tight mb-1.5">Mật khẩu hiện tại</label>
                        <input type="password" name="current_password" id="current_password" required
                            class="block w-full px-4 py-2.5 bg-white border border-gray-200 rounded focus:ring-1 focus:ring-primary-800 focus:border-primary-800 transition-all outline-none font-bold text-[13px] text-gray-900 placeholder:text-gray-300" placeholder="••••••••">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="password" class="block text-[11px] font-bold text-gray-500 uppercase tracking-tight mb-1.5">Mật khẩu mới</label>
                            <input type="password" name="password" id="password" required
                                class="block w-full px-4 py-2.5 bg-white border border-gray-200 rounded focus:ring-1 focus:ring-primary-800 focus:border-primary-800 transition-all outline-none font-bold text-[13px] text-gray-900 placeholder:text-gray-300" placeholder="••••••••">
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-[11px] font-bold text-gray-500 uppercase tracking-tight mb-1.5">Xác nhận mật khẩu</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" required
                                class="block w-full px-4 py-2.5 bg-white border border-gray-200 rounded focus:ring-1 focus:ring-primary-800 focus:border-primary-800 transition-all outline-none font-bold text-[13px] text-gray-900 placeholder:text-gray-300" placeholder="••••••••">
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="bg-gray-900 text-white font-bold px-8 py-3 rounded hover:bg-black transition-all uppercase text-[11px] tracking-wider">
                            Cập nhật bảo mật
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection