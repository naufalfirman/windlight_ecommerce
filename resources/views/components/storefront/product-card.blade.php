@props(['product'])

<a href="{{ route('products.show', $product->slug) }}" class="group block bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden">
    {{-- Image Container --}}
    <div class="relative aspect-square bg-gray-50 overflow-hidden flex items-center justify-center">
        @if($product->images->first())
            <img src="{{ Storage::url($product->images->first()->image) }}" alt="{{ $product->name }}" 
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        @else
            <div class="w-full h-full flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        @endif
        
        @if($product->stock <= 5 && $product->stock > 0)
            <span class="absolute top-3 left-3 bg-red-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">
                Only {{ $product->stock }} left
            </span>
        @elseif($product->stock === 0)
            <div class="absolute inset-0 bg-white/60 flex items-center justify-center backdrop-blur-[2px]">
                <span class="bg-gray-900 text-white text-xs font-bold px-3 py-1.5 rounded-full uppercase tracking-wider">
                    Out of Stock
                </span>
            </div>
        @endif
    </div>

    {{-- Content --}}
    <div class="p-4 text-center">
        <h3 class="text-sm font-semibold text-gray-900 mb-1 truncate group-hover:text-black transition-colors font-serif">
            {{ $product->name }}
        </h3>
        
        <div class="text-xs font-medium text-gray-500 mb-2 truncate">
            {{ $product->category?->name ?? 'Tanpa Kategori' }}
        </div>
        
        <div class="mt-2">
            <span class="text-sm font-bold text-gray-900">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </span>
        </div>
    </div>
</a>
