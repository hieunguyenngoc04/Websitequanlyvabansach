@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Thông tin cá nhân</h1>
            <p class="text-gray-500 text-sm mt-1">Cập nhật thông tin tài khoản và ảnh đại diện của bạn.</p>
        </div>
    </div>

    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left: Avatar -->
            <div class="lg:col-span-1">
                <div class="premium-card p-6 text-center">
                    <div class="relative inline-block group cursor-pointer" onclick="document.getElementById('avatar_file').click()">
                        <div id="avatar-container" class="w-32 h-32 rounded-2xl bg-gradient-to-br from-primary-400 to-primary-600 border-4 border-white shadow-xl flex items-center justify-center text-white text-4xl font-bold overflow-hidden relative">
                            @if($user->avatar_url)
                                <img src="{{ asset('storage/' . $user->avatar_url) }}" id="avatar-preview" alt="{{ $user->name }}" class="w-full h-full object-cover">
                            @else
                                <span id="avatar-initial">{{ substr($user->name, 0, 1) }}</span>
                                <img id="avatar-preview" class="w-full h-full object-cover hidden">
                            @endif
                        </div>
                        <div class="absolute inset-0 flex items-center justify-center bg-black/40 text-white opacity-0 group-hover:opacity-100 transition-opacity rounded-2xl">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <input type="file" name="avatar_file" id="avatar_file" class="hidden" accept="image/*" onchange="previewAvatar(this)">
                    </div>
                    @error('avatar_file') <p class="text-red-500 text-[10px] font-bold mt-2 uppercase tracking-tight">{{ $message }}</p> @enderror
                    <h2 class="mt-4 font-bold text-gray-900">{{ $user->name }}</h2>
                    <p class="text-sm text-gray-500 uppercase tracking-wider font-semibold mt-1">Quản trị viên</p>
                    
                    <div class="mt-6 pt-6 border-t border-gray-100 flex flex-col gap-2">
                        <p class="text-xs text-gray-400 text-left">Định dạng: JPG, PNG, GIF</p>
                        <p class="text-xs text-gray-400 text-left">Dung lượng tối đa: 2MB</p>
                    </div>
                </div>
            </div>

            <!-- Right: Details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Info -->
                <div class="premium-card p-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        Thông tin cơ bản
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="admin-label">Họ và tên</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="admin-input @error('name') error-input @enderror" required>
                            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="space-y-2">
                            <label class="admin-label">Email chuyên dụng</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="admin-input @error('email') error-input @enderror" required>
                            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="space-y-2">
                            <label class="admin-label">Số điện thoại</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="admin-input @error('phone') error-input @enderror">
                            @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="space-y-2">
                            <label class="admin-label">Địa chỉ</label>
                            <input type="text" name="address" value="{{ old('address', $user->address) }}" class="admin-input @error('address') error-input @enderror">
                            @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- Security -->
                <div class="premium-card p-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 00-2 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        Bảo mật
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="admin-label">Mật khẩu mới</label>
                            <input type="password" name="password" class="admin-input @error('password') error-input @enderror" placeholder="Để trống nếu không đổi">
                            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="space-y-2">
                            <label class="admin-label">Xác nhận mật khẩu</label>
                            <input type="password" name="password_confirmation" class="admin-input">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-4">
                    <button type="submit" class="px-8 py-3 bg-primary-600 text-white font-bold rounded-xl shadow-lg shadow-primary-200 hover:bg-primary-700 transform hover:-translate-y-0.5 transition-all">
                        Lưu thay đổi
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function previewAvatar(input) {
    const preview = document.getElementById('avatar-preview');
    const initial = document.getElementById('avatar-initial');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            if (preview) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
            }
            if (initial) {
                initial.classList.add('hidden');
            }
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
