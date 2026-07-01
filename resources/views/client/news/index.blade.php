@extends('layouts.client')

@section('title', 'Tin tức - Tri Thức Books')

@section('content')
<div class="bg-gray-100 border-b border-gray-200 py-8">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        <h1 class="text-2xl font-extrabold text-gray-900 uppercase tracking-tight">Tin tức & Sự kiện</h1>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 lg:px-8 py-12">
    @if($news->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach($news as $article)
            <article class="bg-white rounded-lg border border-gray-100 overflow-hidden group hover:border-primary-800 transition-all flex flex-col">
                <a href="{{ route('news.show', $article->slug) }}" class="block aspect-[16/9] overflow-hidden bg-gray-100">
                    @if($article->image_url)
                        <img src="{{ str_starts_with($article->image_url, 'http') ? $article->image_url : asset('storage/' . $article->image_url) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-300">
                            <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                    @endif
                </a>
                <div class="p-6 flex-1 flex flex-col">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="text-[10px] font-bold text-primary-800 uppercase tracking-widest bg-primary-50 px-2 py-0.5 rounded">{{ $article->category->name ?? 'Tin tức' }}</span>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">{{ $article->created_at->format('d/m/Y') }}</span>
                    </div>
                    <h2 class="text-[16px] font-extrabold text-gray-900 group-hover:text-primary-800 transition-colors uppercase leading-tight mb-3">
                        <a href="{{ route('news.show', $article->slug) }}">{{ $article->title }}</a>
                    </h2>
                    <p class="text-[13px] text-gray-500 line-clamp-3 mb-6 flex-1">{{ $article->summary }}</p>
                    <a href="{{ route('news.show', $article->slug) }}" class="text-[11px] font-bold text-gray-900 uppercase tracking-widest group-hover:translate-x-2 transition-transform inline-flex items-center gap-2">
                        Đọc tiếp
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </article>
            @endforeach
        </div>
        <div class="mt-12">
            {{ $news->links() }}
        </div>
    @else
        <div class="text-center py-20 bg-white rounded border border-gray-100 max-w-2xl mx-auto">
            <svg class="h-12 w-12 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
            <h3 class="text-xl font-bold text-gray-900 mb-2 uppercase">Chưa có tin tức</h3>
            <p class="text-gray-500 text-sm">Vui lòng quay lại sau để cập nhật những tin tức mới nhất từ Tri Thức Books.</p>
        </div>
    @endif
</div>
@endsection
