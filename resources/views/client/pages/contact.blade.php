@extends('layouts.client')

@section('title', 'Liên hệ - ' . ($settings['site_name'] ?? 'Tri Thức Books'))

@section('content')
<!-- Page Header -->
<div class="bg-gray-100 border-b border-gray-200 py-12">
    <div class="max-w-7xl mx-auto px-4 lg:px-8 text-center">
        <h1 class="text-3xl font-extrabold text-gray-900 uppercase tracking-tight">Liên hệ với chúng tôi</h1>
        <p class="mt-4 text-gray-500 font-bold uppercase text-[11px] tracking-widest">Chúng tôi luôn sẵn sàng lắng nghe bạn</p>
    </div>
</div>

<main class="max-w-7xl mx-auto px-4 lg:px-8 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
        <!-- Contact Info -->
        <div class="lg:col-span-5 space-y-10">
            <div>
                <h2 class="text-[14px] font-extrabold text-gray-900 uppercase tracking-widest mb-6 border-b border-gray-200 pb-2">Thông tin liên hệ</h2>
                <div class="space-y-6">
                    <div class="flex gap-4">
                        <div class="h-10 w-10 shrink-0 bg-primary-800 text-white rounded flex items-center justify-center">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-extrabold text-gray-400 uppercase tracking-tight mb-1">Địa chỉ</p>
                            <p class="text-[13px] font-bold text-gray-900">{{ $contact_info['address'] }}</p>
                        </div>
                    </div>
                    
                    <div class="flex gap-4">
                        <div class="h-10 w-10 shrink-0 bg-primary-800 text-white rounded flex items-center justify-center">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-extrabold text-gray-400 uppercase tracking-tight mb-1">Điện thoại</p>
                            <p class="text-[13px] font-bold text-gray-900">{{ $contact_info['phone'] }}</p>
                        </div>
                    </div>
                    
                    <div class="flex gap-4">
                        <div class="h-10 w-10 shrink-0 bg-primary-800 text-white rounded flex items-center justify-center">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-extrabold text-gray-400 uppercase tracking-tight mb-1">Email</p>
                            <p class="text-[13px] font-bold text-gray-900">{{ $contact_info['email'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="p-8 bg-primary-800 rounded text-white">
                <h3 class="text-[14px] font-extrabold uppercase tracking-widest mb-4">Kết nối mạng xã hội</h3>
                <p class="text-[12px] opacity-80 font-medium mb-6 leading-relaxed">Theo dõi chúng tôi để cập nhật những tựa sách mới nhất và chương trình khuyến mãi hấp dẫn.</p>
                <div class="flex gap-4">
                    @if($settings['facebook_url'])
                    <a href="{{ $settings['facebook_url'] }}" class="h-9 w-9 rounded border border-white/20 flex items-center justify-center hover:bg-white hover:text-primary-800 transition-all">
                        <span class="font-bold text-[10px] uppercase">FB</span>
                    </a>
                    @endif
                    @if($settings['instagram_url'])
                    <a href="{{ $settings['instagram_url'] }}" class="h-9 w-9 rounded border border-white/20 flex items-center justify-center hover:bg-white hover:text-primary-800 transition-all">
                        <span class="font-bold text-[10px] uppercase">IG</span>
                    </a>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Contact Form -->
        <div class="lg:col-span-7">
            <div class="bg-white p-8 rounded border border-gray-200 shadow-sm">
                <h2 class="text-[14px] font-extrabold text-gray-900 uppercase tracking-widest mb-6 border-b border-gray-200 pb-2">Gửi tin nhắn cho chúng tôi</h2>
                
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded text-[13px] font-bold flex items-center gap-3">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-[11px] font-bold text-gray-400 uppercase tracking-tight mb-2">Họ và tên</label>
                            <input type="text" name="name" id="name" required placeholder="Nguyễn Văn A"
                                class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded focus:ring-1 focus:ring-primary-800 focus:border-primary-800 outline-none transition-all font-bold text-[13px]">
                        </div>
                        <div>
                            <label for="email" class="block text-[11px] font-bold text-gray-400 uppercase tracking-tight mb-2">Email</label>
                            <input type="email" name="email" id="email" required placeholder="example@gmail.com"
                                class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded focus:ring-1 focus:ring-primary-800 focus:border-primary-800 outline-none transition-all font-bold text-[13px]">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="phone" class="block text-[11px] font-bold text-gray-400 uppercase tracking-tight mb-2">Số điện thoại</label>
                            <input type="text" name="phone" id="phone" placeholder="09xxxxxxxx"
                                class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded focus:ring-1 focus:ring-primary-800 focus:border-primary-800 outline-none transition-all font-bold text-[13px]">
                        </div>
                        <div>
                            <label for="subject" class="block text-[11px] font-bold text-gray-400 uppercase tracking-tight mb-2">Chủ đề</label>
                            <input type="text" name="subject" id="subject" placeholder="Hợp tác, Góp ý..."
                                class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded focus:ring-1 focus:ring-primary-800 focus:border-primary-800 outline-none transition-all font-bold text-[13px]">
                        </div>
                    </div>
                    
                    <div>
                        <label for="message" class="block text-[11px] font-bold text-gray-400 uppercase tracking-tight mb-2">Nội dung tin nhắn</label>
                        <textarea name="message" id="message" rows="5" required placeholder="Nhập nội dung bạn muốn nhắn gửi tại đây..."
                            class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded focus:ring-1 focus:ring-primary-800 focus:border-primary-800 outline-none transition-all font-bold text-[13px]"></textarea>
                    </div>
                    
                    <button type="submit" class="w-full bg-gray-900 text-white font-bold py-3.5 rounded hover:bg-primary-800 transition-all uppercase text-[12px] tracking-widest">
                        Gửi lời nhắn
                    </button>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection
