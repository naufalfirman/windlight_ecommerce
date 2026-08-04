@extends('layouts.storefront')

@section('content')
    {{-- Hero Section --}}
    <div class="relative bg-gray-900 overflow-hidden h-[70vh] sm:h-[80vh] flex items-center justify-center"
         x-data="{ 
            activeSlide: 0, 
            slides: [
                { desktop: '{{ asset('images/background/background_3.PNG') }}', mobile: '{{ asset('images/background/background_3_mobile.png') }}' },
                { desktop: '{{ asset('images/background/background_1.png') }}', mobile: '{{ asset('images/background/background_1_mobile.png') }}' },
                { desktop: '{{ asset('images/background/background_2.PNG') }}', mobile: '{{ asset('images/background/background_2_mobile.png') }}' },
                { desktop: '{{ asset('images/background/background_4.PNG') }}', mobile: '{{ asset('images/background/background_4_mobile.png') }}' },
            ],
            init() {
                if(this.slides.length > 1) {
                    setInterval(() => {
                        this.activeSlide = (this.activeSlide === this.slides.length - 1) ? 0 : this.activeSlide + 1;
                    }, 5000); // Ganti gambar setiap 5 detik
                }
            }
         }">
         
        {{-- Background Slider --}}
        <template x-for="(slide, index) in slides" :key="index">
            <picture class="absolute inset-0 w-full h-full"
                     :class="activeSlide === index ? 'opacity-100' : 'opacity-0'"
                     style="transition: opacity 1s ease-in-out;">
                <source :srcset="slide.mobile" media="(max-width: 640px)">
                <img :src="slide.desktop"
                     class="w-full h-full object-cover object-center"
                     alt="Banner Slide">
            </picture>
        </template>
        
        {{-- Dark Overlay agar tulisan tetap terbaca --}}
        <div class="absolute inset-0 bg-black/40 z-0"></div>
        
        <div class="relative max-w-[1440px] mx-auto px-4 lg:px-8 flex flex-col items-center text-center w-full z-10">
            <h1 class="text-white uppercase mb-2 drop-shadow-lg relative inline-block" style="font-family: 'JerseyM54', sans-serif; letter-spacing: 0.08em; font-size: clamp(2.5rem, 10vw, 8rem);">
                WINDLIGHT<span style="font-family: sans-serif; font-size: 0.5em; position: absolute; top: -0.5em; line-height: 1;">®</span>
            </h1>
            <p class="text-xs sm:text-sm text-white/80 uppercase mb-8" style="letter-spacing: 0.35em;">ELEVATE YOUR STYLE</p>
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ url('/products') }}" class="inline-flex items-center justify-center font-bold text-black bg-white uppercase tracking-widest hover:bg-black hover:text-white transition-colors duration-300 border border-transparent" style="padding: 0.6rem 1.5rem; font-size: 0.65rem;">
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
                <h2 class="text-2xl lg:text-3xl font-serif text-black uppercase tracking-widest mb-4">Produk</h2>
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
