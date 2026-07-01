@extends('layouts.client')

@section('title', 'Hệ thống cửa hàng - ' . ($settings['site_name'] ?? 'Tri Thức Books'))

@section('content')
<!-- Page Header -->
<div class="bg-gray-100 border-b border-gray-200 py-12">
    <div class="max-w-7xl mx-auto px-4 lg:px-8 text-center">
        <h1 class="text-3xl font-extrabold text-gray-900 uppercase tracking-tight">Hệ thống cửa hàng</h1>
        <p class="mt-4 text-gray-500 font-bold uppercase text-[11px] tracking-widest">Tìm cửa hàng Tri Thức Books gần bạn nhất</p>
    </div>
</div>

<main class="max-w-4xl mx-auto px-4 lg:px-8 py-16">
    <div class="bg-white p-10 rounded border border-gray-200 shadow-sm">
        <div class="prose prose-primary max-w-none leading-relaxed text-gray-700 text-[15px] space-y-4 whitespace-pre-line">
            {{ $store_system_content }}
        </div>
        
        <div class="mt-12 grid grid-cols-1 gap-6">
            <div class="border border-gray-100 rounded-lg overflow-hidden h-[400px] bg-gray-50 flex items-center justify-center">
                <div class="text-center p-8">
                    <svg class="h-12 w-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                    <p class="text-[13px] font-bold text-gray-400 uppercase tracking-widest">Bản đồ cửa hàng (Đang cập nhật)</p>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
