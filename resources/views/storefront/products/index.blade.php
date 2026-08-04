@extends('layouts.storefront')

@section('content')
<div class="bg-white min-h-screen pb-24">
    {{-- Header with Background Image --}}
    <div class="relative overflow-hidden border-b border-gray-200 flex items-center justify-center" style="height: 40vh;">
        {{-- Background Image --}}
        <picture class="absolute inset-0 w-full h-full">
            <source srcset="{{ asset('images/background/background_3_mobile.png') }}" media="(max-width: 640px)">
            <img src="{{ asset('images/background/background_3.PNG') }}"
                 class="w-full h-full object-cover object-center"
                 alt="Products Banner">
        </picture>
        
        {{-- Dark Overlay --}}
        <div class="absolute inset-0 bg-black/75"></div>
        {{-- Content --}}
        <div class="relative z-10 text-center px-4">
            <h1 class="text-white uppercase tracking-widest drop-shadow-lg font-serif" style="font-size: clamp(1.5rem, 5vw, 3rem);">Product</h1>
            <div class="w-12 h-0.5 bg-white/60 mx-auto mt-3 mb-3"></div>
            <p class="text-white/80 uppercase tracking-widest" style="font-size: clamp(0.65rem, 1.5vw, 0.875rem);">Windlight Exclusive Brand</p>
        </div>
    </div>

    <div class="max-w-[1440px] mx-auto px-4 lg:px-8 pt-8">
        <div class="flex flex-col lg:flex-row gap-8">
            
            {{-- Mobile Top Sticky Filter Bar --}}
            <div class="lg:hidden sticky top-[60px] z-40 bg-white border-b border-gray-100 py-3 -mx-4 px-4 flex justify-between items-center">
                <button type="button" class="flex items-center gap-2 text-sm font-medium text-black uppercase tracking-widest border border-gray-200 px-4 py-2 hover:bg-gray-50" onclick="document.getElementById('mobile-filter').classList.toggle('hidden')">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Saring
                </button>
            </div>

            {{-- Sidebar Filters (Hidden on Mobile) --}}
            <aside id="mobile-filter" class="hidden lg:block w-full lg:w-64 flex-shrink-0">
                <div class="bg-white lg:sticky lg:top-24 mb-6 lg:mb-0">
                    <h3 class="text-xs font-bold text-black mb-6 uppercase tracking-widest border-b border-gray-100 pb-4">Filter</h3>
                    
                    <form action="{{ url('/products') }}" method="GET" id="filter-form">
                        @if(request('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif
                        @if(request('sort'))
                            <input type="hidden" name="sort" value="{{ request('sort') }}">
                        @endif

                        <div class="space-y-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-900 mb-4 uppercase tracking-widest">Kategori</label>
                                <div class="space-y-3">
                                    <div class="flex items-center">
                                        <input type="radio" name="category" value="" id="cat-all" onchange="this.form.submit()" 
                                            class="h-4 w-4 text-black border-gray-300 focus:ring-black"
                                            {{ !request('category') ? 'checked' : '' }}>
                                        <label for="cat-all" class="ml-3 text-sm text-gray-600 hover:text-black cursor-pointer transition-colors">Semua Kategori</label>
                                    </div>
                                    @foreach($categories as $category)
                                        <div class="flex items-center">
                                            <input type="radio" name="category" value="{{ $category->slug }}" id="cat-{{ $category->id }}" onchange="this.form.submit()"
                                                class="h-4 w-4 text-black border-gray-300 focus:ring-black"
                                                {{ request('category') === $category->slug ? 'checked' : '' }}>
                                            <label for="cat-{{ $category->id }}" class="ml-3 text-sm text-gray-600 hover:text-black cursor-pointer transition-colors">{{ $category->name }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </aside>

            {{-- Main Content --}}
            <div class="flex-1">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                    <div>
                        @if(request('search') || request('category'))
                            <div class="flex flex-wrap gap-2 items-center text-sm text-gray-600">
                                <span class="uppercase tracking-widest text-xs">Menampilkan hasil untuk:</span>
                                @if(request('search'))
                                    <span class="inline-flex items-center px-3 py-1 bg-gray-100 text-black font-medium text-xs uppercase tracking-widest">
                                        "{{ request('search') }}"
                                        <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}" class="ml-2 hover:text-gray-500">&times;</a>
                                    </span>
                                @endif
                                @if(request('category'))
                                    @php $catName = $categories->firstWhere('slug', request('category'))?->name; @endphp
                                    @if($catName)
                                        <span class="inline-flex items-center px-3 py-1 bg-gray-100 text-black font-medium text-xs uppercase tracking-widest">
                                            {{ $catName }}
                                            <a href="{{ request()->fullUrlWithQuery(['category' => null]) }}" class="ml-2 hover:text-gray-500">&times;</a>
                                        </span>
                                    @endif
                                @endif
                                <a href="{{ url('/products') }}" class="text-black hover:underline ml-2 text-xs uppercase tracking-widest">Hapus semua</a>
                            </div>
                        @endif
                    </div>

                    {{-- Sort Dropdown --}}
                    <div class="flex items-center gap-3 shrink-0">
                        <label class="text-xs font-bold text-gray-900 uppercase tracking-widest hidden sm:block">Urutkan:</label>
                        <select onchange="window.location.href=this.value" class="text-sm border-gray-200 focus:ring-black focus:border-black py-2 pl-3 pr-10 rounded-none w-full sm:w-auto">
                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'latest']) }}" {{ request('sort') == 'latest' || !request('sort') ? 'selected' : '' }}>Terbaru</option>
                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_asc']) }}" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga: Rendah ke Tinggi</option>
                            <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_desc']) }}" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga: Tinggi ke Rendah</option>
                        </select>
                    </div>
                </div>

                @if($products->isEmpty())
                    <div class="bg-gray-50 p-16 text-center flex flex-col items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <h3 class="text-base font-medium text-gray-900 mb-2 uppercase tracking-widest">Produk tidak ditemukan</h3>
                        <p class="text-sm text-gray-500 max-w-md mx-auto">Coba sesuaikan pencarian atau filter untuk menemukan apa yang Anda cari.</p>
                        <a href="{{ url('/products') }}" class="mt-8 inline-flex items-center px-8 py-3 text-xs font-bold text-black border border-black hover:bg-black hover:text-white transition-colors uppercase tracking-widest">
                            Hapus Saringan
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                        @foreach($products as $product)
                            <x-storefront.product-card :product="$product" />
                        @endforeach
                    </div>

                    @if($products->hasPages())
                        <div class="mt-12 flex justify-center">
                            {{ $products->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
