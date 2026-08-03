@extends('layouts.storefront')

@section('content')
<div class="bg-gray-50/30 min-h-screen pb-24">
    {{-- Header --}}
    <div class="bg-white border-b border-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-4 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900">All Products</h1>
            <p class="mt-2 text-gray-500">Explore our complete collection of high-quality items.</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 lg:px-8 pt-8">
        <div class="flex flex-col lg:flex-row gap-8">
            
            {{-- Sidebar Filters --}}
            <aside class="w-full lg:w-64 flex-shrink-0">
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm sticky top-24">
                    <h3 class="text-sm font-semibold text-gray-900 mb-4 uppercase tracking-wider">Filters</h3>
                    
                    <form action="{{ url('/products') }}" method="GET">
                        @if(request('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                                <div class="space-y-2">
                                    <div class="flex items-center">
                                        <input type="radio" name="category" value="" id="cat-all" onchange="this.form.submit()" 
                                            class="h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500"
                                            {{ !request('category') ? 'checked' : '' }}>
                                        <label for="cat-all" class="ml-3 text-sm text-gray-600">All Categories</label>
                                    </div>
                                    @foreach($categories as $category)
                                        <div class="flex items-center">
                                            <input type="radio" name="category" value="{{ $category->slug }}" id="cat-{{ $category->id }}" onchange="this.form.submit()"
                                                class="h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500"
                                                {{ request('category') === $category->slug ? 'checked' : '' }}>
                                            <label for="cat-{{ $category->id }}" class="ml-3 text-sm text-gray-600">{{ $category->name }}</label>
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
                @if(request('search') || request('category'))
                    <div class="mb-6 flex flex-wrap gap-2 items-center text-sm text-gray-600">
                        <span>Showing results for:</span>
                        @if(request('search'))
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-blue-50 text-blue-700 font-medium">
                                "{{ request('search') }}"
                                <a href="{{ url('/products?category=' . request('category')) }}" class="ml-2 hover:text-blue-900">&times;</a>
                            </span>
                        @endif
                        @if(request('category'))
                            @php $catName = $categories->firstWhere('slug', request('category'))?->name; @endphp
                            @if($catName)
                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-blue-50 text-blue-700 font-medium">
                                    Category: {{ $catName }}
                                    <a href="{{ url('/products?search=' . request('search')) }}" class="ml-2 hover:text-blue-900">&times;</a>
                                </span>
                            @endif
                        @endif
                        <a href="{{ url('/products') }}" class="text-blue-600 hover:underline ml-2">Clear all</a>
                    </div>
                @endif

                @if($products->isEmpty())
                    <div class="bg-white rounded-2xl p-16 text-center border border-gray-100 shadow-sm flex flex-col items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-gray-200 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <h3 class="text-lg font-medium text-gray-900 mb-1">No products found</h3>
                        <p class="text-gray-500 max-w-md mx-auto">Try adjusting your search or filters to find what you're looking for.</p>
                        <a href="{{ url('/products') }}" class="mt-6 inline-flex items-center px-4 py-2 text-sm font-medium text-blue-600 bg-blue-50 rounded-xl hover:bg-blue-100 transition-colors">
                            Clear all filters
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                        @foreach($products as $product)
                            <x-storefront.product-card :product="$product" />
                        @endforeach
                    </div>

                    @if($products->hasPages())
                        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm">
                            {{ $products->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
