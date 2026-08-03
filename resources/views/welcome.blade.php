@extends('layouts.storefront')

@section('content')
    {{-- Hero Section --}}
    <div class="relative bg-blue-600 overflow-hidden">
        <div class="absolute inset-0">
            <svg class="absolute right-0 top-0 transform translate-x-1/3 -translate-y-1/4" width="800" height="800" fill="none" viewBox="0 0 800 800">
                <circle cx="400" cy="400" r="400" fill="url(#hero-gradient)" fill-opacity="0.2"/>
                <defs>
                    <radialGradient id="hero-gradient" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(400 400) rotate(90) scale(400)">
                        <stop stop-color="#fff"/>
                        <stop offset="1" stop-color="#fff" stop-opacity="0"/>
                    </radialGradient>
                </defs>
            </svg>
        </div>
        
        <div class="relative max-w-7xl mx-auto px-4 lg:px-8 pt-20 pb-24 sm:pt-24 sm:pb-32 flex flex-col items-center text-center">
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white tracking-tight mb-6 max-w-3xl">
                Discover the Best Products for Your Lifestyle
            </h1>
            <p class="text-lg sm:text-xl text-blue-100 max-w-2xl mb-10">
                Shop our curated collection of high-quality items designed to elevate your everyday experience. Fast shipping and guaranteed satisfaction.
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ url('/products') }}" class="inline-flex items-center justify-center px-8 py-3.5 text-base font-semibold text-blue-600 bg-white rounded-xl hover:bg-gray-50 transition-colors shadow-sm">
                    Shop Now
                </a>
                <a href="#featured" class="inline-flex items-center justify-center px-8 py-3.5 text-base font-semibold text-white bg-blue-500/20 hover:bg-blue-500/30 border border-blue-500/30 rounded-xl transition-colors backdrop-blur-sm">
                    View Featured
                </a>
            </div>
        </div>
    </div>

    {{-- Categories Grid --}}
    @if($categories->count() > 0)
    <div class="max-w-7xl mx-auto px-4 lg:px-8 py-16">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-bold text-gray-900">Shop by Category</h2>
            <a href="{{ url('/products') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">Browse all &rarr;</a>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
            @foreach($categories->take(4) as $category)
                <a href="{{ url('/products?category=' . $category->slug) }}" class="group relative flex flex-col items-center justify-center p-6 bg-gray-50 rounded-2xl hover:bg-blue-50 border border-gray-100 transition-colors">
                    <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-sm mb-4 group-hover:scale-110 transition-transform">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                    <span class="font-medium text-gray-900 group-hover:text-blue-700">{{ $category->name }}</span>
                </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Featured Products --}}
    <div id="featured" class="bg-gray-50/50 border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 lg:px-8 py-16 sm:py-24">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-bold text-gray-900">Featured Products</h2>
                <a href="{{ url('/products') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">View all &rarr;</a>
            </div>

            @if($featuredProducts->isEmpty())
                <div class="bg-white rounded-2xl p-12 text-center border border-gray-100">
                    <p class="text-gray-500">No products available at the moment.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($featuredProducts as $product)
                        <x-storefront.product-card :product="$product" />
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
