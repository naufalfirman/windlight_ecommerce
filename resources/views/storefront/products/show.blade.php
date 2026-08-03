@extends('layouts.storefront')

@section('content')
<div class="bg-gray-50/30 min-h-screen py-8 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        
        {{-- Breadcrumbs --}}
        <nav class="flex text-sm text-gray-500 mb-8" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-2">
                <li><a href="{{ url('/') }}" class="hover:text-gray-900">Home</a></li>
                <li><svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg></li>
                <li><a href="{{ url('/products') }}" class="hover:text-gray-900">Products</a></li>
                @if($product->category)
                    <li><svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg></li>
                    <li><a href="{{ url('/products?category=' . $product->category->slug) }}" class="hover:text-gray-900">{{ $product->category->name }}</a></li>
                @endif
                <li><svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg></li>
                <li class="text-gray-900 font-medium truncate" aria-current="page">{{ Str::limit($product->name, 30) }}</li>
            </ol>
        </nav>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="flex flex-col lg:flex-row">
                
                {{-- Product Images Gallery --}}
                <div class="w-full lg:w-1/2 p-6 sm:p-10 border-b lg:border-b-0 lg:border-r border-gray-100">
                    <div class="aspect-[4/3] bg-gray-50 rounded-2xl overflow-hidden relative mb-4">
                        @if($product->images->first())
                            <img src="{{ Storage::url($product->images->first()->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-20 h-20 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        @endif
                    </div>
                    
                    {{-- Thumbnails (If more than 1 image) --}}
                    @if($product->images->count() > 1)
                        <div class="flex gap-4 overflow-x-auto pb-2">
                            @foreach($product->images as $image)
                                <button class="w-20 h-20 flex-shrink-0 rounded-xl overflow-hidden border-2 {{ $loop->first ? 'border-blue-600' : 'border-transparent hover:border-gray-200' }} transition-colors">
                                    <img src="{{ Storage::url($image->image) }}" alt="Thumbnail" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Product Info & Action --}}
                <div class="w-full lg:w-1/2 p-6 sm:p-10 flex flex-col justify-center">
                    <div class="mb-6">
                        @if($product->category)
                            <a href="{{ url('/products?category=' . $product->category->slug) }}" class="text-sm font-semibold text-blue-600 tracking-wide uppercase hover:underline">
                                {{ $product->category->name }}
                            </a>
                        @endif
                        <h1 class="mt-2 text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight">{{ $product->name }}</h1>
                        
                        <div class="mt-4 flex items-center gap-4">
                            <p class="text-3xl font-bold text-gray-900" id="product-price" data-base-price="{{ $product->price }}">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </p>
                            @php
                                $totalStock = $product->variants->count() > 0 ? $product->variants->sum('stock') : $product->stock;
                            @endphp
                            <span id="product-stock-badge" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $totalStock > 0 ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' }}">
                                {{ $totalStock > 0 ? "In Stock ({$totalStock})" : 'Out of Stock' }}
                            </span>
                        </div>
                    </div>

                    <div class="prose prose-sm sm:prose text-gray-500 mb-6 max-w-none">
                        <p>{!! nl2br(e($product->description ?? 'No description available for this product.')) !!}</p>
                    </div>
                    
                    @if($product->note_to_buyer)
                        <div class="bg-blue-50/50 border border-blue-100 p-4 rounded-xl mb-6">
                            <h4 class="text-sm font-semibold text-blue-800 mb-1 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Catatan dari Penjual
                            </h4>
                            <p class="text-sm text-blue-700">{!! nl2br(e($product->note_to_buyer)) !!}</p>
                        </div>
                    @endif

                    <div class="border-t border-gray-100 pt-6 mb-8 space-y-6">
                        <div class="flex items-center gap-4 text-sm text-gray-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
                            <span>Weight: <span class="font-medium text-gray-900">{{ $product->weight }} grams</span></span>
                        </div>

                        {{-- Add to Cart Form --}}
                        <form action="{{ route('cart.add') }}" method="POST" id="add-to-cart-form">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            
                            @php
                                $hasVariants = $product->variants->count() > 0;
                                $sizes = $hasVariants ? $product->variants->pluck('size')->filter()->unique()->values() : collect();
                                $colors = $hasVariants ? $product->variants->pluck('color')->filter()->unique()->values() : collect();
                            @endphp

                            @if($hasVariants)
                                <div class="space-y-4 mb-6">
                                    @if($sizes->count() > 0)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Ukuran</label>
                                            <div class="flex flex-wrap gap-2">
                                                @foreach($sizes as $size)
                                                    <label class="cursor-pointer">
                                                        <input type="radio" name="size" value="{{ $size }}" class="peer sr-only variant-selector" required>
                                                        <span class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium border border-gray-200 rounded-lg peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-700 hover:bg-gray-50 transition-colors">
                                                            {{ $size }}
                                                        </span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    @if($colors->count() > 0)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Warna</label>
                                            <div class="flex flex-wrap gap-2">
                                                @foreach($colors as $color)
                                                    <label class="cursor-pointer">
                                                        <input type="radio" name="color" value="{{ $color }}" class="peer sr-only variant-selector" required>
                                                        <span class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium border border-gray-200 rounded-lg peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-700 hover:bg-gray-50 transition-colors">
                                                            {{ $color }}
                                                        </span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <div class="mt-8 flex flex-col sm:flex-row gap-3">
                                <div class="w-full sm:w-28 relative flex items-center border border-gray-200 rounded-xl overflow-hidden bg-white shrink-0">
                                    <button type="button" class="w-10 h-11 flex items-center justify-center text-gray-500 hover:text-blue-600 hover:bg-blue-50 transition-colors" onclick="document.getElementById('qty').stepDown()">-</button>
                                    <input type="number" id="qty" name="quantity" value="1" min="1" max="{{ $totalStock }}" class="w-full h-11 text-center text-sm font-medium border-0 focus:ring-0 p-0" {{ $totalStock === 0 ? 'disabled' : '' }}>
                                    <button type="button" class="w-10 h-11 flex items-center justify-center text-gray-500 hover:text-blue-600 hover:bg-blue-50 transition-colors" onclick="document.getElementById('qty').stepUp()">+</button>
                                </div>
                                
                                <div class="flex-1 flex flex-col sm:flex-row gap-3">
                                    <button type="submit" name="action" value="add_to_cart" id="add-to-cart-btn" @disabled($totalStock === 0) class="flex-1 flex items-center justify-center gap-2 bg-white text-blue-600 border border-blue-600 font-medium px-4 py-3 rounded-xl hover:bg-blue-50 transition-colors shadow-sm disabled:opacity-50 disabled:cursor-not-allowed">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                        <span id="btn-cart-text" class="whitespace-nowrap text-sm">{{ $totalStock === 0 ? 'Habis' : '+ Keranjang' }}</span>
                                    </button>
                                    <button type="submit" name="action" value="buy_now" id="buy-now-btn" @disabled($totalStock === 0) class="flex-1 flex items-center justify-center gap-2 bg-blue-600 text-white font-medium px-4 py-3 rounded-xl hover:bg-blue-700 transition-colors shadow-sm disabled:opacity-50 disabled:cursor-not-allowed">
                                        <span id="btn-buy-text" class="whitespace-nowrap text-sm">{{ $totalStock === 0 ? 'Habis' : 'Beli Sekarang' }}</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                        
                        @if(session('success'))
                            <div class="mt-4 p-3 bg-green-50 text-green-700 text-sm rounded-xl">
                                {{ session('success') }} <a href="{{ route('cart.index') }}" class="font-bold underline">Lihat Keranjang</a>
                            </div>
                        @endif
                        @if(session('error'))
                            <div class="mt-4 p-3 bg-red-50 text-red-700 text-sm rounded-xl">
                                {{ session('error') }}
                            </div>
                        @endif
                    </div>
                </div>

                @if($hasVariants)
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const variants = @json($product->variants);
                        const basePrice = {{ $product->price }};
                        const form = document.getElementById('add-to-cart-form');
                        const priceDisplay = document.getElementById('product-price');
                        const stockBadge = document.getElementById('product-stock-badge');
                        const qtyInput = document.getElementById('qty');
                        const cartBtn = document.getElementById('add-to-cart-btn');
                        const buyBtn = document.getElementById('buy-now-btn');
                        const btnCartText = document.getElementById('btn-cart-text');
                        const btnBuyText = document.getElementById('btn-buy-text');

                        const formatRupiah = (number) => {
                            return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
                        };

                        form.addEventListener('change', function(e) {
                            if (e.target.classList.contains('variant-selector')) {
                                const selectedSize = form.querySelector('input[name="size"]:checked')?.value || null;
                                const selectedColor = form.querySelector('input[name="color"]:checked')?.value || null;
                                
                                // Find matching variant
                                let match = null;
                                if (selectedSize && selectedColor) {
                                    match = variants.find(v => v.size === selectedSize && v.color === selectedColor);
                                } else if (selectedSize) {
                                    match = variants.find(v => v.size === selectedSize);
                                } else if (selectedColor) {
                                    match = variants.find(v => v.color === selectedColor);
                                }

                                if (match) {
                                    // Update price
                                    const newPrice = basePrice + parseFloat(match.price_adjustment);
                                    priceDisplay.innerText = formatRupiah(newPrice);
                                    
                                    // Update stock & UI
                                    qtyInput.max = match.stock;
                                    if (match.stock > 0) {
                                        stockBadge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700';
                                        stockBadge.innerText = `In Stock (${match.stock})`;
                                        qtyInput.disabled = false;
                                        cartBtn.disabled = false;
                                        buyBtn.disabled = false;
                                        btnCartText.innerText = '+ Keranjang';
                                        btnBuyText.innerText = 'Beli Sekarang';
                                    } else {
                                        stockBadge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-50 text-red-700';
                                        stockBadge.innerText = 'Out of Stock';
                                        qtyInput.disabled = true;
                                        cartBtn.disabled = true;
                                        buyBtn.disabled = true;
                                        btnCartText.innerText = 'Habis';
                                        btnBuyText.innerText = 'Habis';
                                    }
                                }
                            }
                        });
                    });
                </script>
                @endif

                </div>
            </div>
        </div>

        {{-- Related Products --}}
        @if($relatedProducts->count() > 0)
        <div class="mt-16 sm:mt-24">
            <h2 class="text-2xl font-bold text-gray-900 mb-8">You might also like</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $related)
                    <x-storefront.product-card :product="$related" />
                @endforeach
            </div>
        </div>
        @endif

    </div>
</div>
@endsection
