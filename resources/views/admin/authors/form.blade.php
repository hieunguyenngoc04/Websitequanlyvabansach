@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.authors.index') }}" class="p-2 bg-white rounded-xl shadow-sm border border-gray-100 text-gray-500 hover:text-primary-600 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">{{ isset($author) ? 'Chỉnh sửa tác giả' : 'Thêm tác giả mới' }}</h1>
        </div>
    </div>

    <form action="{{ isset($author) ? route('admin.authors.update', $author) : route('admin.authors.store') }}" method="POST" class="space-y-6">
        @csrf
        @if(isset($author)) @method('PUT') @endif

        <div class="premium-card p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label for="name" class="admin-label">Tên tác giả <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $author->name ?? '') }}" 
                        class="admin-input @error('name') error-input @enderror" required>
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-2">
                    <label for="nationality" class="admin-label">Quốc tịch</label>
                    <input type="text" name="nationality" id="nationality" value="{{ old('nationality', $author->nationality ?? '') }}" 
                        class="admin-input @error('nationality') error-input @enderror">
                    @error('nationality') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="space-y-2">
                <label for="biography" class="admin-label">Tiểu sử</label>
                <textarea name="biography" id="biography" rows="5" class="admin-input @error('biography') error-input @enderror">{{ old('biography', $author->biography ?? '') }}</textarea>
                @error('biography') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.authors.index') }}" class="px-6 py-3 text-sm font-bold text-gray-600 hover:text-gray-900 transition-colors">Hủy bỏ</a>
            <button type="submit" class="px-8 py-3 bg-primary-600 text-white font-bold rounded-xl hover:bg-primary-700 transition-all shadow-lg shadow-primary-200">
                Lưu thông tin
            </button>
        </div>
    </form>
</div>
@endsection
