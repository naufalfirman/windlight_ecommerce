@props(['product'])

<a href="{{ route('products.show', $product->slug) }}" class="group block bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden">
    {{-- Image Container --}}
    <div class="relative aspect-[4/3] bg-gray-50 overflow-hidden flex items-center justify-center p-2">
        @if($product->images->first())
            <img src="{{ Storage::url($product->images->first()->image) }}" alt="{{ $product->name }}" 
                 class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500 mix-blend-multiply">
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
    <div class="p-5">
        <div class="text-xs font-medium text-gray-500 mb-2 truncate">
            {{ $product->category?->name ?? 'Uncategorized' }}
        </div>
        
        <h3 class="text-base font-semibold text-gray-900 mb-2 truncate group-hover:text-blue-600 transition-colors">
            {{ $product->name }}
        </h3>
        
        <div class="flex items-center justify-between mt-4">
            <span class="text-lg font-bold text-gray-900">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </span>
            
            <button type="button" @disabled($product->stock === 0) class="w-8 h-8 flex items-center justify-center rounded-full bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
            </button>
        </div>
    </div>
</a>
