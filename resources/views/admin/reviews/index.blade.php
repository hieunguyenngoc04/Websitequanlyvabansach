@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Quản lý đánh giá</h1>
        <p class="text-gray-500 mt-1">Phê duyệt và phản hồi ý kiến khách hàng.</p>
    </div>

    <!-- Filters -->
    <div class="premium-card p-4">
        <form action="{{ route('admin.reviews.index') }}" method="GET" class="flex flex-col lg:flex-row gap-4">
            <div class="flex-1 relative group">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 group-focus-within:text-primary-500 transition-colors">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" 
                    class="admin-input pl-10" placeholder="Tìm tên sách hoặc khách hàng...">
            </div>
            <select name="rating" class="admin-select lg:w-48">
                <option value="">Tất cả đánh giá sao</option>
                @for($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}" {{ request('rating') == $i ? 'selected' : '' }}>{{ $i }} sao</option>
                @endfor
            </select>
            <select name="is_approved" class="admin-select lg:w-48">
                <option value="">Tất cả trạng thái</option>
                <option value="1" {{ request('is_approved') === '1' ? 'selected' : '' }}>Đã duyệt</option>
                <option value="0" {{ request('is_approved') === '0' ? 'selected' : '' }}>Chưa duyệt</option>
            </select>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 lg:flex-none px-6 py-2.5 bg-gray-900 text-white font-bold rounded-xl hover:bg-gray-800 transition-all">Lọc</button>
                <a href="{{ route('admin.reviews.index') }}" class="px-4 py-2.5 bg-gray-100 text-gray-500 font-bold rounded-xl hover:bg-gray-200 transition-all text-center">Xóa</a>
            </div>
        </form>
    </div>

    <div class="premium-card">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100">
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Người dùng & Sách</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Nội dung</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Đánh giá</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Trạng thái</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($reviews as $review)
                    <tr class="hover:bg-gray-50/70 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="text-sm font-bold text-gray-900">{{ $review->user->name }}</span>
                                <span class="text-xs text-primary-600 font-medium">Sách: {{ $review->book->title }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="max-w-xs xl:max-w-md">
                                <p class="text-sm text-gray-600 italic">"{{ $review->comment }}"</p>
                                @if($review->admin_reply)
                                    <div class="mt-2 text-xs bg-primary-50 p-2 rounded-lg border border-primary-100 text-primary-700">
                                        <span class="font-bold">Phản hồi:</span> {{ $review->admin_reply }}
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center text-yellow-500">
                                @for($i = 0; $i < 5; $i++)
                                    <svg class="w-4 h-4 {{ $i < $review->rating ? 'fill-current' : 'text-gray-200 fill-current' }}" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                @endfor
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <form action="{{ route('admin.reviews.toggle', $review) }}" method="POST">
                                @csrf
                                <button type="submit" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold transition-all
                                    {{ $review->is_approved ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                                    {{ $review->is_approved ? 'Đã duyệt' : 'Chưa duyệt' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2 text-gray-400">
                                <!-- Reply Button -->
                                <button onclick="openReplyModal({{ $review->id }}, '{{ addslashes($review->comment) }}')" class="p-2 hover:text-primary-600 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path></svg>
                                </button>
                                <!-- Delete -->
                                <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" onsubmit="return confirm('Xóa đánh giá này?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 hover:text-red-600 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-6 py-12 text-center text-gray-500 italic">Chưa có đánh giá nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $reviews->links() }}
        </div>
    </div>
</div>

<!-- Reply Modal -->
<div id="replyModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-sm hidden animate-in fade-in duration-300">
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-bold text-gray-900">Phản hồi khách hàng</h3>
            <button onclick="closeReplyModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <div class="p-6">
            <p id="originalComment" class="text-sm text-gray-600 italic bg-gray-50 p-4 rounded-xl border border-gray-100 mb-6"></p>
            <form id="replyForm" method="POST">
                @csrf
                <div class="space-y-4">
                    <label class="admin-label">Nội dung phản hồi</label>
                    <textarea name="admin_reply" rows="4" class="admin-input @error('admin_reply') error-input @enderror" placeholder="Nhập phản hồi của bạn...">{{ old('admin_reply') }}</textarea>
                    @error('admin_reply') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" onclick="closeReplyModal()" class="px-4 py-2 text-sm font-bold text-gray-500 hover:text-gray-900 transition-colors">Hủy</button>
                    <button type="submit" class="px-6 py-2 bg-primary-600 text-white font-bold rounded-xl hover:bg-primary-700 shadow-lg shadow-primary-200">Gửi phản hồi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openReplyModal(id, comment) {
    const modal = document.getElementById('replyModal');
    const form = document.getElementById('replyForm');
    const originalText = document.getElementById('originalComment');
    
    form.action = `/admin/reviews/${id}/reply`;
    originalText.innerText = `"${comment}"`;
    modal.classList.remove('hidden');
}

function closeReplyModal() {
    document.getElementById('replyModal').classList.add('hidden');
}

@if($errors->has('admin_reply'))
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('replyModal').classList.remove('hidden');
    });
@endif
</script>
@endsection
