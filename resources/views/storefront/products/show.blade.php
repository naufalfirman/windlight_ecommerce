@extends('layouts.storefront')

@section('title', $product->name . ' - Windlight')
@section('meta_description', Str::limit(strip_tags($product->description ?? 'Beli ' . $product->name . ' di Windlight. Koleksi fashion premium Indonesia.'), 155))

@section('content')
<div class="bg-white min-h-screen py-8 sm:py-12">
    <div class="max-w-[1440px] mx-auto px-4 lg:px-8">
        
        {{-- Breadcrumbs --}}
        <nav class="flex text-sm text-gray-500 mb-8" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-2">
                <li><a href="{{ url('/') }}" class="hover:text-gray-900">Beranda</a></li>
                <li><svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg></li>
                <li><a href="{{ url('/products') }}" class="hover:text-gray-900">Produk</a></li>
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
                            <img id="main-image" src="{{ Storage::url($product->images->first()->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition-opacity duration-300">
                            
                            {{-- Image Navigation --}}
                            @if($product->images->count() > 1)
                                <button onclick="prevImage()" class="hidden sm:block absolute left-2 sm:left-4 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white text-black p-1.5 sm:p-2 rounded-full shadow-sm backdrop-blur-sm transition-all focus:outline-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 sm:w-5 sm:h-5">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                                    </svg>
                                </button>
                                <button onclick="nextImage()" class="hidden sm:block absolute right-2 sm:right-4 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white text-black p-1.5 sm:p-2 rounded-full shadow-sm backdrop-blur-sm transition-all focus:outline-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 sm:w-5 sm:h-5">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                    </svg>
                                </button>
                            @endif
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
                        <div class="flex gap-4 overflow-x-auto pb-2" id="thumbnail-container">
                            @foreach($product->images as $index => $image)
                                <button onclick="changeMainImage({{ $index }})" data-index="{{ $index }}" data-src="{{ Storage::url($image->image) }}" class="thumbnail-btn w-20 h-20 flex-shrink-0 rounded-xl overflow-hidden border-2 {{ $loop->first ? 'border-black' : 'border-transparent hover:border-gray-200' }} transition-colors focus:outline-none">
                                    <img src="{{ Storage::url($image->image) }}" alt="Thumbnail" class="w-full h-full object-cover pointer-events-none">
                                </button>
                            @endforeach
                        </div>
                        <script>
                            let currentImageIndex = 0;
                            const totalImages = {{ $product->images->count() }};
                            
                            function updateImageDisplay(index) {
                                const btn = document.querySelector(`.thumbnail-btn[data-index="${index}"]`);
                                if (!btn) return;
                                
                                const mainImage = document.getElementById('main-image');
                                mainImage.style.opacity = '0.5';
                                setTimeout(() => {
                                    mainImage.src = btn.dataset.src;
                                    mainImage.style.opacity = '1';
                                }, 150);

                                document.querySelectorAll('.thumbnail-btn').forEach(el => {
                                    el.classList.remove('border-black');
                                    el.classList.add('border-transparent', 'hover:border-gray-200');
                                });
                                btn.classList.remove('border-transparent', 'hover:border-gray-200');
                                btn.classList.add('border-black');
                                currentImageIndex = index;
                                
                                // Scroll thumbnail into view if needed
                                btn.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
                            }

                            function changeMainImage(index) {
                                updateImageDisplay(index);
                            }
                            
                            function prevImage() {
                                let newIndex = currentImageIndex - 1;
                                if (newIndex < 0) newIndex = totalImages - 1;
                                updateImageDisplay(newIndex);
                            }
                            
                            function nextImage() {
                                let newIndex = currentImageIndex + 1;
                                if (newIndex >= totalImages) newIndex = 0;
                                updateImageDisplay(newIndex);
                            }
                        </script>
                    @endif
                </div>

                {{-- Product Info & Action --}}
                <div class="w-full lg:w-1/2 p-6 sm:p-10 flex flex-col justify-center">
                    <div class="mb-6">
                        @if($product->category)
                            <a href="{{ url('/products?category=' . $product->category->slug) }}" class="text-xs font-bold text-gray-500 tracking-widest uppercase hover:text-black">
                                {{ $product->category->name }}
                            </a>
                        @endif
                        <h1 class="mt-2 text-3xl sm:text-4xl font-serif text-black tracking-widest uppercase">{{ $product->name }}</h1>
                        
                        <div class="mt-4 flex items-center gap-4">
                            <p class="text-3xl font-bold text-black" id="product-price" data-base-price="{{ $product->price }}">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </p>
                            @php
                                $totalStock = $product->variants->count() > 0 ? $product->variants->sum('stock') : $product->stock;
                            @endphp
                            <span id="product-stock-badge" class="inline-flex items-center px-2.5 py-0.5 rounded-none text-xs font-bold uppercase tracking-widest {{ $totalStock > 0 ? 'bg-gray-100 text-black' : 'bg-red-50 text-red-700' }}">
                                {{ $totalStock > 0 ? "In Stock ({$totalStock})" : 'Out of Stock' }}
                            </span>
                        </div>
                    </div>

                    <div class="prose prose-sm sm:prose text-gray-500 mb-6 max-w-none">
                        <p>{!! nl2br(e($product->description ?? 'Deskripsi tidak tersedia untuk produk ini.')) !!}</p>
                    </div>
                    
                    @if($product->note_to_buyer)
                        <div class="bg-gray-50 border border-gray-200 p-4 rounded-none mb-6">
                            <h4 class="text-xs font-bold text-black uppercase tracking-widest mb-1 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Catatan dari Penjual
                            </h4>
                            <p class="text-sm text-gray-700 font-light">{!! nl2br(e($product->note_to_buyer)) !!}</p>
                        </div>
                    @endif

                    <div class="border-t border-gray-100 pt-6 mb-8 space-y-6">
                        <div class="flex items-center gap-4 text-sm text-gray-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
                            <span>Berat: <span class="font-medium text-gray-900">{{ $product->weight }} gram</span></span>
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
                                            <label class="block text-xs font-bold text-black uppercase tracking-widest mb-2">Pilih Ukuran</label>
                                            <div class="flex flex-wrap gap-2">
                                                @foreach($sizes as $size)
                                                    <label class="cursor-pointer">
                                                        <input type="radio" name="size" value="{{ $size }}" class="peer sr-only variant-selector" required>
                                                        <span class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium border border-gray-200 peer-checked:border-black peer-checked:bg-black peer-checked:text-white hover:border-black hover:text-black transition-colors">
                                                            {{ $size }}
                                                        </span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    @if($colors->count() > 0)
                                        <div>
                                            <label class="block text-xs font-bold text-black uppercase tracking-widest mb-2">Pilih Warna</label>
                                            <div class="flex flex-wrap gap-2">
                                                @foreach($colors as $color)
                                                    <label class="cursor-pointer">
                                                        <input type="radio" name="color" value="{{ $color }}" class="peer sr-only variant-selector" required>
                                                        <span class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium border border-gray-200 peer-checked:border-black peer-checked:bg-black peer-checked:text-white hover:border-black hover:text-black transition-colors">
                                                            {{ $color }}
                                                        </span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            {{-- Sticky Bottom Bar on Mobile --}}
                            <div class="mt-8 flex flex-col sm:flex-row gap-3 fixed bottom-0 left-0 right-0 sm:relative sm:bottom-auto sm:left-auto sm:right-auto p-4 sm:p-0 bg-white sm:bg-transparent border-t border-gray-200 sm:border-none z-40">
                                <div class="hidden sm:flex w-full sm:w-28 relative items-center border border-gray-300 overflow-hidden bg-white shrink-0 h-[48px]">
                                    <button type="button" class="w-10 h-full flex items-center justify-center text-gray-500 hover:text-black hover:bg-gray-50 transition-colors" onclick="document.getElementById('qty').stepDown()">-</button>
                                    <input type="number" id="qty" name="quantity" value="1" min="1" max="{{ $totalStock }}" class="w-full h-full text-center text-sm font-bold border-0 focus:ring-0 p-0" {{ $totalStock === 0 ? 'disabled' : '' }}>
                                    <button type="button" class="w-10 h-full flex items-center justify-center text-gray-500 hover:text-black hover:bg-gray-50 transition-colors" onclick="document.getElementById('qty').stepUp()">+</button>
                                </div>
                                
                                <div class="flex-1 flex flex-row gap-3">
                                    <button type="submit" name="action" value="add_to_cart" id="add-to-cart-btn" @disabled($totalStock === 0) class="flex-1 flex items-center justify-center gap-2 bg-white text-black border border-black font-bold text-xs uppercase tracking-widest px-4 h-[48px] hover:bg-black hover:text-white transition-colors duration-300 disabled:opacity-50 disabled:cursor-not-allowed">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                        <span id="btn-cart-text" class="whitespace-nowrap">{{ $totalStock === 0 ? 'Habis' : '+ Keranjang' }}</span>
                                    </button>
                                    <button type="submit" name="action" value="buy_now" id="buy-now-btn" @disabled($totalStock === 0) class="flex-1 flex items-center justify-center gap-2 bg-black text-white border border-black font-bold text-xs uppercase tracking-widest px-4 h-[48px] hover:bg-gray-900 transition-colors duration-300 disabled:opacity-50 disabled:cursor-not-allowed">
                                        <span id="btn-buy-text" class="whitespace-nowrap">{{ $totalStock === 0 ? 'Habis' : 'Beli Sekarang' }}</span>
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
                                        stockBadge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-none text-xs font-bold uppercase tracking-widest bg-gray-100 text-black';
                                        stockBadge.innerText = `Tersedia (${match.stock})`;
                                        qtyInput.disabled = false;
                                        cartBtn.disabled = false;
                                        buyBtn.disabled = false;
                                        btnCartText.innerText = '+ Keranjang';
                                        btnBuyText.innerText = 'Beli Sekarang';
                                    } else {
                                        stockBadge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-none text-xs font-bold uppercase tracking-widest bg-red-50 text-red-700';
                                        stockBadge.innerText = 'Habis';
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
        <div class="mt-16 sm:mt-24 pb-24 sm:pb-0">
            <h2 class="text-2xl font-bold text-gray-900 mb-8">Mungkin Anda juga suka</h2>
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
