@extends('layouts.storefront')

@section('content')
    {{-- Hero Section --}}
    <div class="relative bg-gray-50 overflow-hidden h-[70vh] sm:h-[80vh] flex items-center justify-center">
        {{-- Background Image (Placeholder for fashion banner) --}}
        <div class="absolute inset-0 bg-gray-200">
            <div class="absolute inset-0 bg-black/30"></div>
        </div>
        
        <div class="relative max-w-[1440px] mx-auto px-4 lg:px-8 flex flex-col items-center text-center w-full z-10">
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white tracking-widest uppercase font-serif mb-6 max-w-4xl drop-shadow-md">
                Elevate Your Style
            </h1>
            <!-- <p class="text-sm sm:text-base text-gray-200 max-w-2xl mb-10 tracking-widest uppercase font-light">
                Your Style
            </p> -->
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ url('/products') }}" class="inline-flex items-center justify-center px-10 py-4 text-xs font-bold text-black bg-white uppercase tracking-widest hover:bg-black hover:text-white transition-colors duration-300 border border-transparent">
                    Belanja Sekarang
                </a>
            </div>
        </div>
    </div>

    <!-- {{-- Categories Grid --}}
    @if($categories->count() > 0)
    <div class="max-w-[1440px] mx-auto px-4 lg:px-8 py-20">
        <div class="flex flex-col items-center mb-12">
            <h2 class="text-2xl lg:text-3xl font-serif text-black uppercase tracking-widest mb-4">Categories</h2>
            <div class="w-12 h-0.5 bg-black"></div>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-8">
            @foreach($categories->take(4) as $category)
                <a href="{{ url('/products?category=' . $category->slug) }}" class="group block relative overflow-hidden bg-gray-50 aspect-[3/4]">
                    <div class="absolute inset-0 bg-gray-200 group-hover:scale-105 transition-transform duration-700"></div>
                    <div class="absolute inset-0 bg-black/10 group-hover:bg-black/20 transition-colors duration-500"></div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-white font-serif uppercase tracking-widest text-sm lg:text-base border border-white px-6 py-3 bg-black/30 backdrop-blur-sm group-hover:bg-black/50 transition-colors">{{ $category->name }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
    @endif -->

    {{-- Featured Products --}}
    <div id="featured" class="bg-white border-t border-gray-200">
        <div class="max-w-[1440px] mx-auto px-4 lg:px-8 py-20">
            <div class="flex flex-col items-center mb-12">
                <h2 class="text-2xl lg:text-3xl font-serif text-black uppercase tracking-widest mb-4">Arsip Pilihan</h2>
                <div class="w-12 h-0.5 bg-black"></div>
            </div>

            @if($featuredProducts->isEmpty())
                <div class="p-12 text-center">
                    <p class="text-gray-400 uppercase tracking-widest text-sm">Belum ada produk saat ini.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-12">
                    @foreach($featuredProducts as $product)
                        <x-storefront.product-card :product="$product" />
                    @endforeach
                </div>
                <div class="mt-16 text-center">
                    <a href="{{ url('/products') }}" class="inline-flex items-center justify-center px-10 py-4 text-xs font-bold text-black uppercase tracking-widest hover:bg-black hover:text-white transition-colors duration-300 border border-black">
                        Lihat Semua Koleksi
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
