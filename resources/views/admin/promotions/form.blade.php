@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.promotions.index') }}" class="p-2 bg-white rounded-xl shadow-sm border border-gray-100 text-gray-500 hover:text-primary-600 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">{{ isset($promotion) ? 'Chỉnh sửa mã' : 'Tạo mã khuyến mãi mới' }}</h1>
    </div>

    <form action="{{ isset($promotion) ? route('admin.promotions.update', $promotion) : route('admin.promotions.store') }}" method="POST" class="space-y-6">
        @csrf
        @if(isset($promotion)) @method('PUT') @endif

        <div class="premium-card p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label for="code" class="admin-label">Mã khuyến mãi <span class="text-red-500">*</span></label>
                    <input type="text" name="code" id="code" value="{{ old('code', $promotion->code ?? '') }}" class="admin-input font-mono uppercase @error('code') error-input @enderror" placeholder="VD: GIAM20" required>
                    @error('code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-2">
                    <label for="is_active" class="admin-label">Trạng thái</label>
                    <select name="is_active" id="is_active" class="admin-select">
                        <option value="1" {{ old('is_active', $promotion->is_active ?? 1) == 1 ? 'selected' : '' }}>Kích hoạt</option>
                        <option value="0" {{ old('is_active', $promotion->is_active ?? 1) == 0 ? 'selected' : '' }}>Tạm dừng</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label for="discount_type" class="admin-label">Loại giảm giá <span class="text-red-500">*</span></label>
                    <select name="discount_type" id="discount_type" class="admin-select @error('discount_type') error-input @enderror">
                        <option value="percent" {{ old('discount_type', $promotion->discount_type ?? '') == 'percent' ? 'selected' : '' }}>Phần trăm (%)</option>
                        <option value="fixed" {{ old('discount_type', $promotion->discount_type ?? '') == 'fixed' ? 'selected' : '' }}>Số tiền cố định (đ)</option>
                    </select>
                    @error('discount_type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-2">
                    <label for="discount_value" class="admin-label">Giá trị giảm <span class="text-red-500">*</span></label>
                    <input type="number" name="discount_value" id="discount_value" value="{{ old('discount_value', $promotion->discount_value ?? '') }}" class="admin-input @error('discount_value') error-input @enderror" required>
                    @error('discount_value') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label for="start_date" class="admin-label">Ngày bắt đầu</label>
                    <input type="date" name="start_date" id="start_date" value="{{ old('start_date', isset($promotion->start_date) ? date('Y-m-d', strtotime($promotion->start_date)) : '') }}" class="admin-input @error('start_date') error-input @enderror">
                    @error('start_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-2">
                    <label for="end_date" class="admin-label">Ngày kết thúc</label>
                    <input type="date" name="end_date" id="end_date" value="{{ old('end_date', isset($promotion->end_date) ? date('Y-m-d', strtotime($promotion->end_date)) : '') }}" class="admin-input @error('end_date') error-input @enderror">
                    @error('end_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="space-y-2">
                <label for="description" class="admin-label">Mô tả chương trình</label>
                <textarea name="description" id="description" rows="3" class="admin-input">{{ old('description', $promotion->description ?? '') }}</textarea>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.promotions.index') }}" class="px-6 py-3 text-sm font-bold text-gray-600">Hủy</a>
            <button type="submit" class="px-8 py-3 bg-primary-600 text-white font-bold rounded-xl hover:bg-primary-700 shadow-lg shadow-primary-200 transition-all">
                Lưu mã khuyến mãi
            </button>
        </div>
    </form>
</div>
@endsection