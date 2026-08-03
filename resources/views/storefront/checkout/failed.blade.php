@extends('layouts.storefront')

@section('content')
<div class="bg-gray-50/30 min-h-screen flex items-center justify-center py-16 px-4">
    <div class="max-w-lg w-full text-center">
        
        {{-- Icon --}}
        <div class="w-24 h-24 mx-auto mb-8 rounded-full bg-red-100 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </div>

        {{-- Message --}}
        <h1 class="text-3xl font-bold text-gray-900 mb-3">Payment Failed</h1>
        <p class="text-gray-500 mb-2">Your payment for order <span class="font-semibold text-gray-700">{{ $order->invoice_number }}</span> was unsuccessful or cancelled.</p>
        <p class="text-sm text-gray-400 mb-10">Don't worry — your order has been saved. You can try paying again at any time.</p>

        {{-- Order Summary Card --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-8 text-left">
            <h2 class="text-base font-semibold text-gray-900 mb-4">Order Summary</h2>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Order ID</span>
                    <span class="font-mono font-medium text-gray-900">{{ $order->invoice_number }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Total Amount</span>
                    <span class="font-semibold text-gray-900">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Status</span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-50 text-red-700">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('orders.show', $order) }}"
               class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-blue-600 text-white font-semibold text-sm rounded-xl hover:bg-blue-700 active:scale-95 transition-all shadow-sm shadow-blue-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Try Again
            </a>
            <a href="{{ route('home') }}"
               class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-white text-gray-700 font-semibold text-sm rounded-xl border border-gray-200 hover:bg-gray-50 active:scale-95 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Continue Shopping
            </a>
        </div>
        
        <p class="mt-8 text-xs text-gray-400">
            Need help? Contact our support team or visit your 
            <a href="{{ route('orders.index') }}" class="text-blue-600 hover:underline">Order History</a>.
        </p>

    </div>
</div>
@endsection
