@extends('layouts.client')

@section('title', $book->title . ' - Tri Thức Books')

@section('content')
<!-- Breadcrumb -->
<div class="bg-gray-50 border-b border-gray-200 py-4">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        <nav aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2 text-[11px] font-bold uppercase text-gray-500">
                <li><a href="{{ route('home') }}" class="hover:text-primary-800">Trang chủ</a></li>
                <li><svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></li>
                <li><a href="{{ route('books.index') }}" class="hover:text-primary-800">Sách</a></li>
                <li><svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></li>
                <li class="text-primary-800 truncate max-w-[200px] md:max-w-none">{{ $book->title }}</li>
            </ol>
        </nav>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <!-- Product Images -->
        <div class="lg:col-span-5">
            <div class="border border-gray-200 rounded-lg overflow-hidden bg-gray-50 aspect-[3/4]">
                @if($book->cover_image)
                    <img id="main-image" src="{{ str_starts_with($book->cover_image, 'http') ? $book->cover_image : asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center bg-gray-100">
                        <img src="https://images.unsplash.com/photo-1543005187-9efb1ada679f?auto=format&fit=crop&q=80&w=400" alt="Placeholder" class="w-full h-full object-cover opacity-50 grayscale">
                    </div>
                @endif
            </div>

            @if($book->images->count() > 0)
            <div class="grid grid-cols-5 gap-3 mt-4">
                @php $mainUrl = str_starts_with($book->cover_image, 'http') ? $book->cover_image : asset('storage/' . $book->cover_image); @endphp
                <button onclick="changeImage('{{ $mainUrl }}')" class="aspect-square rounded border border-primary-800 p-0.5">
                    <img src="{{ $mainUrl }}" class="w-full h-full object-cover">
                </button>
                @foreach($book->images as $image)
                @php $imgUrl = str_starts_with($image->image_path, 'http') ? $image->image_path : asset('storage/' . $image->image_path); @endphp
                <button onclick="changeImage('{{ $imgUrl }}')" class="aspect-square rounded border border-gray-200 p-0.5 hover:border-primary-800">
                    <img src="{{ $imgUrl }}" class="w-full h-full object-cover">
                </button>
                @endforeach
            </div>
            @endif
        </div>

        <!-- Product Info -->
        <div class="lg:col-span-7">
            <div class="mb-6">
                @foreach($book->categories as $cat)
                    <a href="{{ route('books.category', $cat->slug) }}" class="text-[11px] font-bold text-primary-800 uppercase tracking-wider mb-2 inline-block mr-3 hover:underline">{{ $cat->name }}</a>
                @endforeach
                <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 leading-tight uppercase mb-4">{{ $book->title }}</h1>
                
                <div class="flex items-center gap-6 text-[12px] text-gray-500 mb-6">
                    <div class="flex items-center gap-1 text-accent-500">
                        @for($i = 0; $i < 5; $i++)
                            <svg class="h-3.5 w-3.5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        @endfor
                        <span class="text-gray-900 font-bold ml-1">4.9</span>
                    </div>
                    <span class="h-3 w-px bg-gray-200"></span>
                    <span>{{ $book->reviews->count() }} đánh giá</span>
                    <span class="h-3 w-px bg-gray-200"></span>
                    <span>Mã sách: <span class="text-gray-900 font-bold">#{{ str_pad($book->id, 6, '0', STR_PAD_LEFT) }}</span></span>
                </div>

                <div class="flex items-baseline gap-4 mb-8">
                    <span class="text-3xl font-extrabold text-primary-800">{{ number_format($book->selling_price) }}đ</span>
                    @if($book->original_price > $book->selling_price)
                        <span class="text-lg text-gray-400 line-through">{{ number_format($book->original_price) }}đ</span>
                        <span class="bg-red-50 text-red-600 text-[11px] font-bold px-2 py-0.5 rounded border border-red-100">-{{ round((($book->original_price - $book->selling_price)/$book->original_price)*100) }}%</span>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-y-4 gap-x-10 py-6 border-y border-gray-100 mb-8">
                    <div class="flex flex-col">
                        <span class="text-[11px] text-gray-400 uppercase font-bold mb-1">Tác giả</span>
                        <a href="{{ route('books.author', $book->author->slug) }}" class="text-[13px] font-bold text-gray-800 hover:text-primary-800 transition-colors uppercase">{{ $book->author->name }}</a>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-[11px] text-gray-400 uppercase font-bold mb-1">Nhà xuất bản</span>
                        <span class="text-[13px] font-bold text-gray-800 uppercase">{{ $book->publisher->name }}</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-[11px] text-gray-400 uppercase font-bold mb-1">Định dạng</span>
                        <span class="text-[13px] font-bold text-gray-800 uppercase">{{ $book->format }}</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-[11px] text-gray-400 uppercase font-bold mb-1">Trạng thái</span>
                        <span class="text-[13px] font-bold {{ $book->stock_quantity > 0 ? 'text-green-600' : 'text-red-500' }} uppercase">
                            {{ $book->stock_quantity > 0 ? 'Còn hàng (' . $book->stock_quantity . ')' : 'Tạm hết' }}
                        </span>
                    </div>
                </div>

                @if($book->stock_quantity > 0 && $book->is_active)
                <div class="flex flex-col sm:flex-row gap-4 mb-6">
                    <div class="flex items-center border border-gray-200 rounded h-11 w-fit overflow-hidden bg-white">
                        <button type="button" onclick="decrementValue()" class="w-10 h-full flex items-center justify-center text-gray-600 hover:bg-gray-50 transition-colors border-r border-gray-200">−</button>
                        <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ $book->stock_quantity }}" class="w-12 h-full text-center font-bold text-[14px] outline-none border-none bg-transparent">
                        <button type="button" onclick="incrementValue()" class="w-10 h-full flex items-center justify-center text-gray-600 hover:bg-gray-50 transition-colors border-l border-gray-200">+</button>
                    </div>
                    <button type="button" onclick="addToCart({{ $book->id }}, document.getElementById('quantity').value)" class="flex-1 bg-white text-primary-800 border-2 border-primary-800 font-extrabold h-11 rounded hover:bg-primary-50 transition-all uppercase text-[11px] tracking-widest">
                        Thêm vào giỏ
                    </button>
                    <button type="button" onclick="buyNow({{ $book->id }})" class="flex-[1.5] bg-primary-800 text-white font-extrabold h-11 rounded hover:bg-primary-900 transition-all uppercase text-[11px] tracking-widest shadow-lg shadow-primary-800/20">
                        Mua ngay
                    </button>
                    <button type="button" onclick="toggleWishlist({{ $book->id }}, this)" class="w-11 h-11 border border-gray-200 rounded flex items-center justify-center text-gray-400 hover:text-red-500 transition-colors bg-white">
                        <svg class="h-5 w-5 {{ Auth::check() && Auth::user()->wishlists()->where('book_id', $book->id)->exists() ? 'fill-red-500 text-red-500' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    </button>
                </div>
                @else
                <div class="flex flex-col sm:flex-row gap-4 mb-6">
                    <button type="button" disabled class="flex-1 bg-gray-200 text-gray-400 border border-gray-200 font-extrabold h-11 rounded cursor-not-allowed uppercase text-[11px] tracking-widest">
                        Sản phẩm tạm hết hàng
                    </button>
                    <button type="button" onclick="toggleWishlist({{ $book->id }}, this)" class="w-11 h-11 border border-gray-200 rounded flex items-center justify-center text-gray-400 hover:text-red-500 transition-colors bg-white">
                        <svg class="h-5 w-5 {{ Auth::check() && Auth::user()->wishlists()->where('book_id', $book->id)->exists() ? 'fill-red-500 text-red-500' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    </button>
                </div>
                @endif

                <div class="p-4 bg-gray-50 rounded border border-gray-100 flex items-center gap-4">
                    <svg class="h-6 w-6 text-primary-800 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    <p class="text-[12px] text-gray-600">Sách được bảo đảm 100% chính hãng, đóng gói kỹ lưỡng và giao hàng tận nơi nhanh chóng.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabs Section -->
<div class="bg-white border-t border-gray-200 py-16">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <!-- Main Content -->
            <div class="lg:col-span-8 space-y-12">
                <section>
                    <h3 class="text-sm font-extrabold text-gray-900 uppercase tracking-widest border-b-2 border-primary-800 pb-2 mb-6 inline-block">Mô tả tác phẩm</h3>
                    <div class="prose prose-sm max-w-none text-gray-600 leading-relaxed">
                        {!! $book->description !!}
                    </div>
                </section>

                <section>
                    <h3 class="text-sm font-extrabold text-gray-900 uppercase tracking-widest border-b-2 border-primary-800 pb-2 mb-6 inline-block">Thông tin chi tiết</h3>
                    <div class="border border-gray-200 rounded overflow-hidden">
                        <table class="w-full text-[13px] text-left border-collapse">
                            <tr class="border-b border-gray-100">
                                <th class="px-6 py-3 bg-gray-50 w-40 font-bold text-gray-500 uppercase tracking-wider text-[11px]">ISBN</th>
                                <td class="px-6 py-3 text-gray-800">{{ $book->isbn }}</td>
                            </tr>
                            <tr class="border-b border-gray-100">
                                <th class="px-6 py-3 bg-gray-50 w-40 font-bold text-gray-500 uppercase tracking-wider text-[11px]">Kích thước</th>
                                <td class="px-6 py-3 text-gray-800">{{ $book->dimensions }}</td>
                            </tr>
                            <tr class="border-b border-gray-100">
                                <th class="px-6 py-3 bg-gray-50 w-40 font-bold text-gray-500 uppercase tracking-wider text-[11px]">Trọng lượng</th>
                                <td class="px-6 py-3 text-gray-800 uppercase">{{ $book->weight }}g</td>
                            </tr>
                            <tr class="border-b border-gray-100">
                                <th class="px-6 py-3 bg-gray-50 w-40 font-bold text-gray-500 uppercase tracking-wider text-[11px]">Số trang</th>
                                <td class="px-6 py-3 text-gray-800">{{ $book->pages }} trang</td>
                            </tr>
                            <tr>
                                <th class="px-6 py-3 bg-gray-50 w-40 font-bold text-gray-500 uppercase tracking-wider text-[11px]">Định dạng</th>
                                <td class="px-6 py-3 text-gray-800 uppercase">{{ $book->format }}</td>
                            </tr>
                        </table>
                    </div>
                </section>

                <section id="reviews">
                    <h3 class="text-sm font-extrabold text-gray-900 uppercase tracking-widest border-b-2 border-primary-800 pb-2 mb-6 inline-block">Đánh giá từ độc giả</h3>
                    @auth
                        <form action="{{ route('reviews.store') }}" method="POST" class="mb-10 bg-gray-50 p-6 rounded border border-gray-100">
                            @csrf
                            <input type="hidden" name="book_id" value="{{ $book->id }}">
                            <div class="mb-4">
                                <label class="block text-[11px] font-bold text-gray-500 uppercase mb-2">Đánh giá của bạn</label>
                                <div class="flex flex-row-reverse justify-end gap-1">
                                    @for($i = 5; $i >= 1; $i--)
                                        <input type="radio" name="rating" id="star{{ $i }}" value="{{ $i }}" class="hidden peer" {{ $i == 5 ? 'checked' : '' }}>
                                        <label for="star{{ $i }}" class="cursor-pointer text-gray-200 peer-checked:text-accent-500 peer-hover:text-accent-400 hover:text-accent-400 transition-colors peer-checked:fill-accent-500">
                                            <svg class="h-6 w-6 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                        </label>
                                    @endfor
                                </div>
                                <style>
                                    .peer:checked ~ label { color: #f59e0b; fill: #f59e0b; }
                                    label:hover ~ label { color: #f59e0b; fill: #f59e0b; }
                                </style>
                            </div>
                            <div class="mb-4">
                                <textarea name="comment" rows="3" class="w-full border border-gray-200 rounded p-3 text-[13px] outline-none focus:ring-1 focus:ring-primary-800" placeholder="Chia sẻ cảm nhận của bạn về cuốn sách này..."></textarea>
                            </div>
                            <button type="submit" class="bg-gray-900 text-white px-6 py-2 rounded text-[11px] font-bold uppercase hover:bg-black transition-all">Gửi đánh giá</button>
                        </form>
                    @else
                        <div class="p-6 bg-gray-50 rounded border border-gray-100 text-center mb-10">
                            <p class="text-[12px] text-gray-500 uppercase font-bold mb-4">Vui lòng đăng nhập để gửi đánh giá</p>
                            <a href="{{ route('login') }}" class="inline-block bg-white border border-gray-200 px-6 py-2 rounded text-[11px] font-bold text-primary-800 uppercase hover:bg-primary-800 hover:text-white transition-all">Đăng nhập</a>
                        </div>
                    @endauth

                    <div class="space-y-6">
                        @forelse($book->reviews()->where('is_approved', true)->latest()->get() as $review)
                            <div class="pb-6 border-b border-gray-100 last:border-none">
                                <div class="flex items-center justify-between mb-2">
                                    <h5 class="text-[13px] font-bold text-gray-800 uppercase">{{ $review->user->name }}</h5>
                                    <span class="text-[11px] text-gray-400">{{ $review->created_at->format('d/m/Y') }}</span>
                                </div>
                                <div class="flex text-accent-500 mb-2">
                                    @for($i = 0; $i < $review->rating; $i++)
                                        <svg class="h-3 w-3 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    @endfor
                                </div>
                                <p class="text-[13px] text-gray-600 leading-relaxed italic">"{{ $review->comment }}"</p>
                            </div>
                        @empty
                            <p class="text-[12px] text-gray-400 italic text-center py-10">Chưa có đánh giá nào cho cuốn sách này.</p>
                        @endforelse
                    </div>
                </section>
            </div>

            <!-- Sidebar -->
            <aside class="lg:col-span-4 space-y-10">
                <div class="bg-gray-50 p-6 rounded border border-gray-200">
                    <h4 class="text-[12px] font-extrabold text-gray-900 uppercase tracking-widest mb-6 border-b border-gray-200 pb-2">Gợi ý cho bạn</h4>
                    <div class="space-y-6">
                        @foreach($relatedBooks as $rBook)
                        <a href="{{ route('books.show', $rBook->slug) }}" class="flex gap-4 group">
                            <div class="w-16 h-24 border border-gray-200 rounded overflow-hidden flex-shrink-0 bg-gray-100">
                                @if($rBook->cover_image)
                                    <img src="{{ asset('storage/' . $rBook->cover_image) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                                @endif
                            </div>
                            <div class="flex flex-col justify-center min-w-0">
                                <h5 class="text-[12px] font-bold text-gray-800 line-clamp-2 uppercase group-hover:text-primary-800 transition-colors leading-snug mb-1">{{ $rBook->title }}</h5>
                                <p class="text-[11px] text-gray-500 truncate mb-1">{{ $rBook->author->name }}</p>
                                <span class="text-[13px] font-bold text-primary-800">{{ number_format($rBook->selling_price) }}đ</span>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>

<script>
    function changeImage(src) {
        document.getElementById('main-image').src = src;
    }

    function incrementValue() {
        var input = document.getElementById('quantity');
        var value = parseInt(input.value, 10);
        if(value < {{ $book->stock_quantity }}) {
            input.value = value + 1;
        }
    }

    function decrementValue() {
        var input = document.getElementById('quantity');
        var value = parseInt(input.value, 10);
        if(value > 1) {
            input.value = value - 1;
        }
    }

    function buyNow(bookId) {
        const qty = document.getElementById('quantity').value;
        addToCart(bookId, qty, true);
    }

    function toggleWishlist(bookId, btn) {
        fetch('{{ route('wishlist.toggle') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ book_id: bookId })
        })
        .then(response => {
            if (response.status === 401) {
                window.location.href = '{{ route('login') }}';
                return;
            }
            return response.json();
        })
        .then(data => {
            if (data && data.success) {
                const svg = btn.querySelector('svg');
                if (data.action === 'added') {
                    svg.classList.add('fill-primary-800', 'text-primary-800');
                    if (typeof showToast === 'function') showToast('Đã thêm vào yêu thích', 'success');
                } else {
                    svg.classList.remove('fill-primary-800', 'text-primary-800');
                    if (typeof showToast === 'function') showToast('Đã xóa khỏi yêu thích', 'success');
                }
            }
        });
    }
</script>
@endsection
