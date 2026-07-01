@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.faqs.index') }}" class="p-2 bg-white rounded-xl shadow-sm border border-gray-100 text-gray-500 hover:text-primary-600 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">{{ isset($faq) ? 'Chỉnh sửa câu hỏi FAQ' : 'Tạo câu hỏi FAQ mới' }}</h1>
    </div>

    <form action="{{ isset($faq) ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}" method="POST" class="space-y-6">
        @csrf
        @if(isset($faq)) @method('PUT') @endif

        <div class="premium-card p-8 space-y-6">
            <div class="space-y-2">
                <label for="question" class="admin-label">Câu hỏi hiển thị <span class="text-red-500">*</span></label>
                <input type="text" name="question" id="question" value="{{ old('question', $faq->question ?? '') }}" class="admin-input @error('question') error-input @enderror" placeholder="VD: Làm sao để liên hệ hỗ trợ?" required>
                @error('question') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label for="answer" class="admin-label">Nội dung câu trả lời <span class="text-red-500">*</span></label>
                <textarea name="answer" id="answer" rows="6" class="admin-input @error('answer') error-input @enderror" placeholder="Nhập câu trả lời chi tiết hiển thị cho người dùng..." required>{{ old('answer', $faq->answer ?? '') }}</textarea>
                <p class="text-xs text-gray-400 mt-1">Lưu ý: Nhập câu trả lời dạng văn bản thô hoặc dòng xuống hàng bình thường để hiển thị đẹp nhất trong ô chat.</p>
                @error('answer') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label for="keywords" class="admin-label">Từ khóa kích hoạt (Keywords)</label>
                    <input type="text" name="keywords" id="keywords" value="{{ old('keywords', $faq->keywords ?? '') }}" class="admin-input @error('keywords') error-input @enderror" placeholder="VD: lien he, sdt, hot line, dien thoai">
                    <p class="text-xs text-gray-400 mt-1">Các từ khóa cách nhau bằng dấu phẩy. Chatbot sẽ tự động quét khớp từ khóa này để trả lời.</p>
                    @error('keywords') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label for="order_position" class="admin-label">Thứ tự hiển thị</label>
                    <input type="number" name="order_position" id="order_position" value="{{ old('order_position', $faq->order_position ?? 0) }}" class="admin-input @error('order_position') error-input @enderror" placeholder="VD: 0">
                    <p class="text-xs text-gray-400 mt-1 font-medium">Số nhỏ hơn sẽ xếp trước trong danh sách gợi ý của chatbot.</p>
                    @error('order_position') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center gap-3">
                <input type="checkbox" name="is_active" id="is_active_chk" value="1" {{ old('is_active', $faq->is_active ?? 1) ? 'checked' : '' }} class="w-5 h-5 text-primary-600 border-gray-300 rounded focus:ring-primary-500 transition-all cursor-pointer">
                <label for="is_active_chk" class="text-sm font-bold text-gray-700 select-none cursor-pointer">Kích hoạt hiển thị cho khách hàng</label>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.faqs.index') }}" class="px-6 py-3 text-sm font-bold text-gray-600">Hủy</a>
            <button type="submit" class="px-8 py-3 bg-primary-600 text-white font-bold rounded-xl hover:bg-primary-700 shadow-lg shadow-primary-200 transition-all">
                Lưu câu hỏi
            </button>
        </div>
    </form>
</div>
@endsection
