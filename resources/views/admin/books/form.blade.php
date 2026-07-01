@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.books.index') }}" class="p-2 bg-white rounded-xl shadow-sm border border-gray-100 text-gray-500 hover:text-primary-600 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">
                {{ isset($book) ? 'Chỉnh sửa sách' : 'Thêm sách mới' }}
            </h1>
            <p class="text-gray-500 text-sm">Cập nhật thông tin chi tiết và tình trạng kho.</p>
        </div>
    </div>

    <form action="{{ isset($book) ? route('admin.books.update', $book) : route('admin.books.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        @csrf
        @if(isset($book))
            @method('PUT')
        @endif

        <div class="lg:col-span-2 space-y-8">
            <!-- Basic Info -->
            <div class="premium-card p-8 space-y-6">
                <h2 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-4">Thông tin cơ bản</h2>
                
                <div class="space-y-2">
                    <label for="title" class="admin-label">Tiêu đề sách <span class="text-red-500">*</span></label>
                    <input type="text" name="title" id="title" value="{{ old('title', $book->title ?? '') }}" 
                        class="admin-input @error('title') error-input @enderror"
                        placeholder="Nhập tiêu đề sách..." required>
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label for="author_id" class="admin-label">Tác giả <span class="text-red-500">*</span></label>
                        <select name="author_id" id="author_id" class="admin-select @error('author_id') error-input @enderror">
                            @foreach($authors as $author)
                                <option value="{{ $author->id }}" {{ old('author_id', $book->author_id ?? '') == $author->id ? 'selected' : '' }}>{{ $author->name }}</option>
                            @endforeach
                        </select>
                        @error('author_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-2">
                        <label for="publisher_id" class="admin-label">Nhà xuất bản <span class="text-red-500">*</span></label>
                        <select name="publisher_id" id="publisher_id" class="admin-select @error('publisher_id') error-input @enderror">
                            @foreach($publishers as $publisher)
                                <option value="{{ $publisher->id }}" {{ old('publisher_id', $book->publisher_id ?? '') == $publisher->id ? 'selected' : '' }}>{{ $publisher->name }}</option>
                            @endforeach
                        </select>
                        @error('publisher_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-bold text-gray-700">Danh mục <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 p-4 bg-gray-50 rounded-2xl border @error('categories') border-red-300 @else border-gray-100 @enderror max-h-48 overflow-y-auto">
                        @foreach($categories as $category)
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <input type="checkbox" name="categories[]" value="{{ $category->id }}"
                                {{ in_array($category->id, old('categories', isset($book) ? $book->categories->pluck('id')->toArray() : [])) ? 'checked' : '' }}
                                class="admin-checkbox shadow-sm">
                            <span class="text-xs font-medium text-gray-600 group-hover:text-gray-900">{{ $category->name }}</span>
                        </label>
                        @endforeach
                    </div>
                    @error('categories') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Pricing & Inventory -->
            <div class="premium-card p-8 space-y-6">
                <h2 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-4">Giá & Kho hàng</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label for="original_price" class="admin-label">Giá gốc (đ) <span class="text-red-500">*</span></label>
                        <input type="number" name="original_price" id="original_price" value="{{ old('original_price', $book->original_price ?? '') }}" 
                            class="admin-input @error('original_price') error-input @enderror" required>
                        @error('original_price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-2">
                        <label for="selling_price" class="admin-label">Giá bán (đ) <span class="text-red-500">*</span></label>
                        <input type="number" name="selling_price" id="selling_price" value="{{ old('selling_price', $book->selling_price ?? '') }}" 
                            class="admin-input @error('selling_price') error-input @enderror" required>
                        @error('selling_price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-2">
                        <label for="stock_quantity" class="admin-label">Số lượng <span class="text-red-500">*</span></label>
                        <input type="number" name="stock_quantity" id="stock_quantity" value="{{ old('stock_quantity', $book->stock_quantity ?? '') }}" 
                            class="admin-input @error('stock_quantity') error-input @enderror" required>
                        @error('stock_quantity') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="premium-card p-8 space-y-6">
                <h2 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-4">Mô tả chi tiết</h2>
                <div class="space-y-4">
                    <div class="space-y-2">
                        <label for="summary" class="admin-label">Tóm tắt ngắn</label>
                        <textarea name="summary" id="summary" class="editor @error('summary') error-input @enderror">{{ old('summary', $book->summary ?? '') }}</textarea>
                        @error('summary') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-2">
                        <label for="description" class="admin-label">Nội dung chi tiết</label>
                        <textarea name="description" id="description" class="editor @error('description') error-input @enderror">{{ old('description', $book->description ?? '') }}</textarea>
                        @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Options -->
        <div class="space-y-8">
            <!-- Cover Image -->
            <div class="premium-card p-6 space-y-4">
                <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider">Ảnh bìa</h2>
                <div class="space-y-4">
                    <div class="relative group cursor-pointer" onclick="document.getElementById('cover_image_file').click()">
                        <div id="image-frame" class="w-full aspect-[3/4] bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200 group-hover:border-primary-400 group-hover:bg-primary-50/30 transition-all duration-300 flex flex-col items-center justify-center overflow-hidden relative">
                            @if(isset($book) && $book->cover_image)
                                <img src="{{ asset('storage/' . $book->cover_image) }}" id="preview" class="w-full h-full object-cover">
                            @else
                                <div id="preview-placeholder" class="flex flex-col items-center justify-center text-gray-400 group-hover:text-primary-500 transition-colors">
                                    <div class="w-16 h-16 mb-3 rounded-2xl bg-white shadow-sm border border-gray-100 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    </div>
                                    <span class="text-xs font-bold uppercase tracking-widest">Chọn ảnh bìa</span>
                                    <span class="text-[10px] mt-1 text-gray-400">JPG, PNG up to 2MB</span>
                                </div>
                                <img id="preview" class="w-full h-full object-cover hidden">
                            @endif
                            
                            <!-- Overlay on hover -->
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <span class="bg-white/20 backdrop-blur-md text-white px-4 py-2 rounded-xl text-xs font-bold border border-white/30">Thay đổi ảnh</span>
                            </div>
                        </div>
                        <input type="file" name="cover_image_file" id="cover_image_file" class="hidden" accept="image/*" onchange="previewImage(this)">
                    </div>
                    @error('cover_image_file') <p class="text-red-500 text-[10px] font-bold mt-1 uppercase tracking-tight">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Gallery Images -->
            <div class="premium-card p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider">Bộ sưu tập ảnh</h2>
                    <span class="text-[10px] font-bold text-primary-600 bg-primary-50 px-2 py-1 rounded-lg uppercase">Tối đa 5 ảnh</span>
                </div>
                
                <div id="gallery-preview" class="grid grid-cols-3 gap-3">
                    @if(isset($book))
                        @foreach($book->images as $image)
                            <div class="aspect-square rounded-xl overflow-hidden border border-gray-100 relative group shadow-sm bg-gray-50">
                                <img src="{{ asset('storage/' . $image->image_url) }}" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <button type="button" class="p-1.5 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors shadow-lg">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    @endif
                    
                    <!-- Add Button Frame -->
                    <label class="aspect-square rounded-xl border-2 border-dashed border-gray-200 flex flex-col items-center justify-center cursor-pointer hover:border-primary-400 hover:bg-primary-50/30 transition-all group">
                        <input type="file" name="gallery_images[]" id="gallery_images" class="hidden" accept="image/*" multiple onchange="previewGallery(this)">
                        <div class="w-8 h-8 rounded-lg bg-white shadow-sm border border-gray-100 flex items-center justify-center text-gray-400 group-hover:text-primary-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        </div>
                    </label>
                </div>
                <p class="text-[10px] text-gray-400 leading-tight">Click để chọn nhiều ảnh cho bộ sưu tập của sản phẩm.</p>
            </div>
            <div class="premium-card p-6 space-y-6">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-bold text-gray-700">Trạng thái hiển thị</span>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ old('is_active', $book->is_active ?? true) ? 'checked' : '' }}>
                        <div class="admin-toggle"></div>
                    </label>
                </div>

                <div class="space-y-4 pt-4 border-t border-gray-100">
                    <div class="space-y-2">
                        <label for="sku" class="admin-label !text-gray-500 !text-xs uppercase">Mã SKU</label>
                        <input type="text" name="sku" id="sku" value="{{ old('sku', $book->sku ?? '') }}" class="admin-input !bg-gray-100/50">
                    </div>
                    <div class="space-y-2">
                        <label for="isbn" class="admin-label !text-gray-500 !text-xs uppercase">Mã ISBN</label>
                        <input type="text" name="isbn" id="isbn" value="{{ old('isbn', $book->isbn ?? '') }}" class="admin-input !bg-gray-100/50">
                    </div>
                </div>
            </div>

            <div class="space-y-3">
                <button type="submit" class="w-full py-4 bg-primary-600 text-white font-bold rounded-2xl hover:bg-primary-700 transition-all shadow-xl shadow-primary-100">
                    {{ isset($book) ? 'Cập nhật sản phẩm' : 'Lưu sản phẩm' }}
                </button>
                <a href="{{ route('admin.books.index') }}" class="block w-full py-4 text-center text-gray-500 font-bold hover:text-gray-900 transition-colors">
                    Hủy bỏ
                </a>
            </div>
        </div>
    </form>
</div>

<script>
function previewImage(input) {
    const preview = document.getElementById('preview');
    const placeholder = document.getElementById('preview-placeholder');
    const frame = document.getElementById('image-frame');
    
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

function previewGallery(input) {
    const previewContainer = document.getElementById('gallery-preview');
    const addButton = previewContainer.querySelector('label');
    
    if (input.files) {
        Array.from(input.files).forEach(file => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'aspect-square rounded-xl overflow-hidden border border-gray-100 relative group shadow-sm bg-gray-50 animate-in fade-in zoom-in-95 duration-300';
                div.innerHTML = `
                    <img src="${e.target.result}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <button type="button" onclick="this.parentElement.parentElement.remove()" class="p-1.5 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors shadow-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </div>
                `;
                previewContainer.insertBefore(div, addButton);
            }
            reader.readAsDataURL(file);
        });
    }
}
</script>
@endsection
