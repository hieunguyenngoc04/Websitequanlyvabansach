@extends('layouts.client')

@section('title', 'Giới thiệu - ' . ($settings['site_name'] ?? 'Tri Thức Books'))

@section('content')
<!-- Page Header -->
<div class="bg-gray-100 border-b border-gray-200 py-12">
    <div class="max-w-7xl mx-auto px-4 lg:px-8 text-center">
        <h1 class="text-3xl font-extrabold text-gray-900 uppercase tracking-tight">Giới thiệu về chúng tôi</h1>
        <p class="mt-4 text-gray-500 font-bold uppercase text-[11px] tracking-widest">{{ $settings['site_slogan'] ?? 'Lan tỏa tri thức, kết nối tâm hồn' }}</p>
    </div>
</div>

<main class="max-w-4xl mx-auto px-4 lg:px-8 py-16">
    <div class="prose prose-primary max-w-none">
        <div class="bg-white p-10 rounded border border-gray-200 shadow-sm leading-relaxed text-gray-700 text-[15px] space-y-6">
            {!! nl2br(e($about_content)) !!}
        </div>
    </div>
    
    <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
        <div class="p-6 bg-gray-50 rounded">
            <div class="h-12 w-12 bg-primary-800 text-white rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            </div>
            <h3 class="text-[13px] font-extrabold text-gray-900 uppercase tracking-tight mb-2">Đa dạng đầu sách</h3>
            <p class="text-[12px] text-gray-500 font-medium">Hàng ngàn tựa sách từ nhiều lĩnh vực khác nhau.</p>
        </div>
        <div class="p-6 bg-gray-50 rounded">
            <div class="h-12 w-12 bg-primary-800 text-white rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
            <h3 class="text-[13px] font-extrabold text-gray-900 uppercase tracking-tight mb-2">Giao hàng nhanh</h3>
            <p class="text-[12px] text-gray-500 font-medium">Hệ thống vận chuyển tối ưu, nhận hàng sớm nhất.</p>
        </div>
        <div class="p-6 bg-gray-50 rounded">
            <div class="h-12 w-12 bg-primary-800 text-white rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            </div>
            <h3 class="text-[13px] font-extrabold text-gray-900 uppercase tracking-tight mb-2">Chất lượng đảm bảo</h3>
            <p class="text-[12px] text-gray-500 font-medium">Sách chính hãng, đóng gói cẩn thận từng chi tiết.</p>
        </div>
    </div>
</main>
@endsection
