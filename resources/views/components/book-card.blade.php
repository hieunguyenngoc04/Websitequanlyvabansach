<div class="group bg-white rounded-lg border border-gray-200 overflow-hidden flex flex-col h-full hover:border-primary-800/50 transition-all duration-300">
    <!-- Image Section -->
    <div class="relative aspect-[2/3] overflow-hidden bg-gray-100">
        @if($book->cover_image)
            <img src="{{ str_starts_with($book->cover_image, 'http') ? $book->cover_image : asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
        @else
            <div class="w-full h-full flex items-center justify-center bg-gray-100">
                <img src="https://images.unsplash.com/photo-1543005187-9efb1ada679f?auto=format&fit=crop&q=80&w=400" alt="Placeholder" class="w-full h-full object-cover opacity-50 grayscale group-hover:opacity-70 transition-opacity">
            </div>
        @endif
        
        <!-- Hover Quick Actions -->
        <div class="absolute bottom-0 left-0 right-0 p-3 translate-y-full group-hover:translate-y-0 transition-transform duration-300 bg-white/90 backdrop-blur-sm border-t border-gray-100 flex justify-center gap-4">
            <button onclick="addToCart({{ $book->id }})" class="text-gray-600 hover:text-primary-800 transition-colors">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            </button>
            <button onclick="toggleWishlistCard({{ $book->id }}, this)" class="text-gray-600 hover:text-red-500 transition-colors">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
            </button>
        </div>

        @if($book->original_price > $book->selling_price)
            <div class="absolute top-2 left-2 bg-accent-500 text-white text-[10px] font-bold px-2 py-0.5 rounded">
                -{{ round((($book->original_price - $book->selling_price) / $book->original_price) * 100) }}%
            </div>
        @endif
    </div>

    <!-- Info Section -->
    <div class="p-3 flex flex-col flex-1">
        <a href="{{ route('books.show', $book->slug) }}" class="text-[13px] font-bold text-gray-800 line-clamp-2 leading-snug hover:text-primary-800 mb-1 h-9">
            {{ $book->title }}
        </a>
        <p class="text-[11px] text-gray-500 truncate mb-2">{{ $book->author->name }}</p>
        
        <div class="mt-auto flex flex-wrap items-baseline gap-2">
            <span class="text-[14px] font-extrabold text-primary-800">{{ number_format($book->selling_price) }}đ</span>
            @if($book->original_price > $book->selling_price)
                <span class="text-[11px] text-gray-400 line-through">{{ number_format($book->original_price) }}đ</span>
            @endif
        </div>
    </div>
</div>
