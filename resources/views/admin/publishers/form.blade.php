@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.publishers.index') }}" class="p-2 bg-white rounded-xl shadow-sm border border-gray-100 text-gray-500 hover:text-primary-600 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">{{ isset($publisher) ? 'Chỉnh sửa NXB' : 'Thêm NXB mới' }}</h1>
        </div>
    </div>

    <form action="{{ isset($publisher) ? route('admin.publishers.update', $publisher) : route('admin.publishers.store') }}" method="POST" class="space-y-6">
        @csrf
        @if(isset($publisher)) @method('PUT') @endif

        <div class="premium-card p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div class="space-y-2">
                    <label for="name" class="admin-label">Tên nhà xuất bản <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $publisher->name ?? '') }}" 
                        class="admin-input @error('name') error-input @enderror" required>
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <!-- Website -->
                <div class="space-y-2">
                    <label for="website" class="admin-label">Website</label>
                    <input type="text" name="website" id="website" value="{{ old('website', $publisher->website ?? '') }}" 
                        class="admin-input @error('website') error-input @enderror">
                    @error('website') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <!-- Email -->
                <div class="space-y-2">
                    <label for="email" class="admin-label">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $publisher->email ?? '') }}" 
                        class="admin-input @error('email') error-input @enderror">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <!-- Phone -->
                <div class="space-y-2">
                    <label for="phone" class="admin-label">Số điện thoại</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $publisher->phone ?? '') }}" 
                        class="admin-input @error('phone') error-input @enderror">
                    @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <!-- Address -->
            <div class="space-y-2">
                <label for="address" class="admin-label">Địa chỉ</label>
                <input type="text" name="address" id="address" value="{{ old('address', $publisher->address ?? '') }}" 
                    class="admin-input @error('address') error-input @enderror">
                @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.publishers.index') }}" class="px-6 py-3 text-sm font-bold text-gray-600 hover:text-gray-900 transition-colors">Hủy bỏ</a>
            <button type="submit" class="px-8 py-3 bg-primary-600 text-white font-bold rounded-xl hover:bg-primary-700 transition-all shadow-lg shadow-primary-200">
                Lưu thông tin
            </button>
        </div>
    </form>
</div>
@endsection
