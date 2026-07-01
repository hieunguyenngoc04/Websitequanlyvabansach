@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.categories.index') }}" class="p-2 bg-white rounded-xl shadow-sm border border-gray-100 text-gray-500 hover:text-primary-600 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">
                {{ isset($category) ? 'Chỉnh sửa danh mục' : 'Thêm danh mục mới' }}
            </h1>
            <p class="text-gray-500">Điền thông tin chi tiết cho danh mục của bạn.</p>
        </div>
    </div>

    <form action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if(isset($category))
            @method('PUT')
        @endif

        <div class="premium-card p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div class="space-y-2">
                    <label for="name" class="admin-label">Tên danh mục <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $category->name ?? '') }}" 
                        class="admin-input @error('name') error-input @enderror"
                        placeholder="VD: Văn học Việt Nam" required>
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Parent Category -->
                <div class="space-y-2">
                    <label for="parent_id" class="admin-label">Danh mục cha</label>
                    <select name="parent_id" id="parent_id" 
                        class="admin-select @error('parent_id') error-input @enderror">
                        <option value="">-- Chọn danh mục cha --</option>
                        @foreach($parentCategories as $parent)
                            <option value="{{ $parent->id }}" {{ old('parent_id', $category->parent_id ?? '') == $parent->id ? 'selected' : '' }}>
                                {{ $parent->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('parent_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Icon/Image -->
            <div class="space-y-4">
                <label class="admin-label">Ảnh đại diện danh mục</label>
                <div class="relative group cursor-pointer max-w-[200px]" onclick="document.getElementById('icon_file').click()">
                    <div id="icon-frame" class="w-full aspect-square bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200 group-hover:border-primary-400 group-hover:bg-primary-50/30 transition-all duration-300 flex flex-col items-center justify-center overflow-hidden relative">
                        @if(isset($category) && $category->icon_url)
                            <img src="{{ asset('storage/' . $category->icon_url) }}" id="icon-preview" class="w-full h-full object-cover">
                        @else
                            <div id="icon-placeholder" class="flex flex-col items-center justify-center text-gray-400 group-hover:text-primary-500 transition-colors">
                                <div class="w-12 h-12 mb-2 rounded-xl bg-white shadow-sm border border-gray-100 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                </div>
                                <span class="text-[10px] font-bold uppercase tracking-widest">Chọn ảnh</span>
                            </div>
                            <img id="icon-preview" class="w-full h-full object-cover hidden">
                        @endif
                        
                        <!-- Overlay on hover -->
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <span class="bg-white/20 backdrop-blur-md text-white px-3 py-1.5 rounded-lg text-[10px] font-bold border border-white/30">Thay đổi</span>
                        </div>
                    </div>
                    <input type="file" name="icon_file" id="icon_file" class="hidden" accept="image/*" onchange="previewIcon(this)">
                </div>
                @error('icon_file') <p class="text-red-500 text-[10px] font-bold mt-1 uppercase tracking-tight">{{ $message }}</p> @enderror
                <p class="text-[10px] text-gray-400 mt-2">Nên sử dụng ảnh vuông, dung lượng dưới 2MB. Ảnh này sẽ hiển thị ở menu danh mục.</p>
            </div>

            <!-- Description -->
            <div class="space-y-2">
                <label for="description" class="admin-label">Mô tả</label>
                <textarea name="description" id="description" rows="4" 
                    class="admin-input @error('description') error-input @enderror"
                    placeholder="Nhập mô tả ngắn về danh mục...">{{ old('description', $category->description ?? '') }}</textarea>
                @error('description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Active Status -->
            <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-2xl border border-gray-100">
                <div class="flex items-center h-5">
                    <input id="is_active" name="is_active" type="checkbox" value="1" {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}
                        class="admin-checkbox">
                </div>
                <div class="ml-3 text-sm">
                    <label for="is_active" class="admin-label">Cho phép hiển thị</label>
                    <p class="text-gray-500 text-xs">Danh mục này sẽ xuất hiện trên cửa hàng nếu được chọn.</p>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.categories.index') }}" class="px-6 py-3 text-sm font-bold text-gray-600 hover:text-gray-900 transition-colors">Hủy bỏ</a>
            <button type="submit" class="px-8 py-3 bg-primary-600 text-white font-bold rounded-xl hover:bg-primary-700 transition-all shadow-lg shadow-primary-200">
                {{ isset($category) ? 'Cập nhật danh mục' : 'Lưu danh mục' }}
            </button>
        </div>
    </form>
</div>
<script>
function previewIcon(input) {
    const preview = document.getElementById('icon-preview');
    const placeholder = document.getElementById('icon-placeholder');
    const frame = document.getElementById('icon-frame');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            if (placeholder) placeholder.classList.add('hidden');
            frame.classList.remove('border-dashed');
            frame.classList.add('border-solid', 'border-gray-100');
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
