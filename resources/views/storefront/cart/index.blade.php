@extends('layouts.storefront')

@section('content')
<div class="bg-gray-50/30 min-h-screen py-8 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Shopping Cart</h1>

        @if(session('success'))
            <div class="mb-6 flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 text-sm rounded-xl px-4 py-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 text-sm rounded-xl px-4 py-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('error') }}
            </div>
        @endif

        @if($cartItems->isEmpty())
            <div class="bg-white rounded-2xl p-16 text-center border border-gray-100 shadow-sm flex flex-col items-center">
                <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Your cart is empty</h3>
                <p class="text-gray-500 max-w-md mx-auto mb-8">Looks like you haven't added anything to your cart yet.</p>
                <a href="{{ url('/products') }}" class="inline-flex items-center px-6 py-3 text-sm font-medium text-white bg-blue-600 rounded-xl hover:bg-blue-700 transition-colors shadow-sm">
                    Start Shopping
                </a>
            </div>
        @else
            <div class="flex flex-col lg:flex-row gap-8">
                
                {{-- Cart Items --}}
                <div class="flex-1 space-y-4">
                    @foreach($cartItems as $item)
                        <div class="bg-white rounded-2xl border border-gray-100 p-4 sm:p-6 shadow-sm flex flex-col sm:flex-row gap-6">
                            
                            {{-- Product Image --}}
                            <a href="{{ route('products.show', $item->product->slug) }}" class="w-full sm:w-32 h-32 flex-shrink-0 rounded-xl bg-gray-50 overflow-hidden relative border border-gray-100 block">
                                @if($item->product->images->first())
                                    <img src="{{ Storage::url($item->product->images->first()->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                @endif
                            </a>

                            {{-- Item Info --}}
                            <div class="flex-1 flex flex-col justify-between">
                                <div class="flex justify-between items-start gap-4">
                                    <div>
                                        <h3 class="text-base font-semibold text-gray-900 line-clamp-2 hover:text-blue-600 transition-colors">
                                            <a href="{{ route('products.show', $item->product->slug) }}">{{ $item->product->name }}</a>
                                        </h3>
                                        <p class="text-sm text-gray-500 mt-1">Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                    </div>
                                    <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-gray-400 hover:text-red-500 transition-colors p-1" title="Remove item">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>

                                <div class="flex items-center justify-between mt-4">
                                    <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center">
                                        @csrf
                                        @method('PATCH')
                                        <div class="w-24 relative flex items-center border border-gray-200 rounded-lg overflow-hidden bg-white h-9">
                                            <button type="submit" name="quantity" value="{{ $item->quantity - 1 }}" class="w-8 h-full flex items-center justify-center text-gray-500 hover:text-blue-600 hover:bg-blue-50 transition-colors">-</button>
                                            <input type="text" readonly value="{{ $item->quantity }}" class="w-full text-center text-sm font-medium border-0 focus:ring-0 p-0 text-gray-900">
                                            <button type="submit" name="quantity" value="{{ $item->quantity + 1 }}" class="w-8 h-full flex items-center justify-center text-gray-500 hover:text-blue-600 hover:bg-blue-50 transition-colors">+</button>
                                        </div>
                                        @if($item->quantity > $item->product->stock)
                                            <p class="text-xs text-red-500 ml-3">Only {{ $item->product->stock }} available</p>
                                        @endif
                                    </form>
                                    <p class="text-lg font-bold text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Order Summary --}}
                <div class="w-full lg:w-96 flex-shrink-0">
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm sticky top-24">
                        <h3 class="text-lg font-bold text-gray-900 mb-6">Order Summary</h3>
                        
                        <div class="space-y-4 text-sm text-gray-600 mb-6">
                            <div class="flex justify-between">
                                <span>Subtotal</span>
                                <span class="font-medium text-gray-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Shipping</span>
                                <span>Calculated at checkout</span>
                            </div>
                        </div>

                        <div class="border-t border-gray-100 pt-4 mb-8">
                            <div class="flex justify-between items-center">
                                <span class="text-base font-bold text-gray-900">Total</span>
                                <span class="text-xl font-bold text-gray-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Including VAT if applicable</p>
                        </div>

                        <a href="{{ route('checkout.index') }}" class="w-full flex items-center justify-center gap-2 bg-blue-600 text-white font-medium px-6 py-3.5 rounded-xl hover:bg-blue-700 transition-colors shadow-sm">
                            Proceed to Checkout
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
