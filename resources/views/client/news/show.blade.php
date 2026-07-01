@extends('layouts.client')

@section('title', $article->title . ' - Tri Thức Books')

@section('content')
<div class="bg-gray-50 border-b border-gray-200 py-4">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        <nav aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2 text-[11px] font-bold uppercase text-gray-500">
                <li><a href="{{ route('home') }}" class="hover:text-primary-800">Trang chủ</a></li>
                <li><svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></li>
                <li><a href="{{ route('news.index') }}" class="hover:text-primary-800">Tin tức</a></li>
                <li><svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></li>
                <li class="text-primary-800 truncate max-w-[200px] md:max-w-none">{{ $article->title }}</li>
            </ol>
        </nav>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 lg:px-8 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
        <article class="lg:col-span-8">
            <div class="mb-8">
                <div class="flex items-center gap-4 mb-4">
                    <span class="text-[11px] font-bold text-primary-800 uppercase tracking-widest bg-primary-50 px-3 py-1 rounded">{{ $article->category->name ?? 'Tin tức' }}</span>
                    <span class="text-[11px] font-bold text-gray-400 uppercase tracking-widest">{{ $article->created_at->format('d/m/Y') }}</span>
                    <span class="text-[11px] font-bold text-gray-400 uppercase tracking-widest flex items-center gap-1">
                        <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        {{ $article->view_count }}
                    </span>
                </div>
                <h1 class="text-2xl md:text-4xl font-extrabold text-gray-900 uppercase leading-tight mb-6">{{ $article->title }}</h1>
                <p class="text-[16px] text-gray-600 font-bold leading-relaxed mb-8 border-l-4 border-primary-800 pl-6 italic">
                    {{ $article->summary }}
                </p>
                @if($article->image_url)
                    <div class="aspect-[16/9] rounded-xl overflow-hidden mb-8 border border-gray-100 shadow-sm">
                        <img src="{{ str_starts_with($article->image_url, 'http') ? $article->image_url : asset('storage/' . $article->image_url) }}" class="w-full h-full object-cover">
                    </div>
                @endif
                <div class="prose prose-lg max-w-none text-gray-700 leading-loose">
                    {!! $article->content !!}
                </div>
            </div>

            <!-- Share -->
            <div class="border-t border-b border-gray-100 py-6 flex items-center justify-between mb-12">
                <span class="text-[11px] font-bold text-gray-400 uppercase tracking-widest">Chia sẻ bài viết:</span>
                <div class="flex gap-3">
                    <a href="#" class="h-8 w-8 bg-blue-600 text-white rounded-full flex items-center justify-center hover:opacity-80 transition-opacity">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
                    </a>
                    <a href="#" class="h-8 w-8 bg-blue-400 text-white rounded-full flex items-center justify-center hover:opacity-80 transition-opacity">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path></svg>
                    </a>
                </div>
            </div>
        </article>

        <!-- Sidebar -->
        <aside class="lg:col-span-4 space-y-12">
            <div>
                <h3 class="text-[12px] font-extrabold text-gray-900 uppercase tracking-widest mb-6 border-b border-gray-200 pb-2">Tin liên quan</h3>
                <div class="space-y-6">
                    @foreach($relatedNews as $rNews)
                    <a href="{{ route('news.show', $rNews->slug) }}" class="flex gap-4 group">
                        <div class="w-20 h-20 rounded overflow-hidden flex-shrink-0 bg-gray-100 border border-gray-100">
                            @if($rNews->image_url)
                                <img src="{{ str_starts_with($rNews->image_url, 'http') ? $rNews->image_url : asset('storage/' . $rNews->image_url) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @endif
                        </div>
                        <div class="flex flex-col justify-center min-w-0">
                            <h4 class="text-[13px] font-bold text-gray-800 line-clamp-2 uppercase group-hover:text-primary-800 transition-colors leading-tight mb-2">{{ $rNews->title }}</h4>
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-tight">{{ $rNews->created_at->format('d/m/Y') }}</span>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>

            <div class="bg-primary-800 rounded-lg p-8 text-white text-center">
                <h4 class="text-xl font-black uppercase mb-4 leading-tight">Đăng ký nhận tin từ Tri Thức</h4>
                <p class="text-primary-100 text-[13px] mb-6">Nhận ngay thông báo về sách mới và các chương trình ưu đãi đặc biệt.</p>
                <form class="space-y-3">
                    <input type="email" placeholder="Email của bạn..." class="w-full bg-primary-900/30 border border-primary-700 rounded px-4 py-3 text-[13px] outline-none focus:ring-1 focus:ring-white transition-all text-white placeholder:text-primary-300">
                    <button type="button" class="w-full bg-white text-primary-800 font-extrabold py-3 rounded uppercase text-[11px] tracking-widest hover:bg-primary-50 transition-all">Đăng ký ngay</button>
                </form>
            </div>
        </aside>
    </div>
</div>
@endsection
