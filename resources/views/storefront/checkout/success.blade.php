@extends('layouts.storefront')

@section('content')
<div class="bg-gray-50/30 min-h-screen py-16">
    <div class="max-w-2xl mx-auto px-4 lg:px-8 text-center">
        
        <div class="w-24 h-24 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <h1 class="text-3xl font-bold text-gray-900 mb-4">Order Placed Successfully!</h1>
        <p class="text-gray-500 mb-8">Thank you for your purchase. Your order number is <span class="font-bold text-gray-900">{{ $order->invoice_number }}</span></p>

        <div class="bg-white border border-gray-100 shadow-sm rounded-2xl p-6 md:p-8 mb-8 text-left">
            <h2 class="text-lg font-bold text-gray-900 mb-4 border-b pb-4">Order Details</h2>
            
            <div class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Date</span>
                    <span class="font-medium text-gray-900">{{ $order->created_at->format('d M Y, H:i') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Status</span>
                    <span class="font-medium text-yellow-600 uppercase">{{ $order->payment_status }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Total Amount</span>
                    <span class="font-bold text-gray-900 text-lg">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        @if($snapToken && $order->payment_status === 'pending')
            <button id="pay-button" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-blue-600 text-white font-medium px-8 py-3.5 rounded-xl hover:bg-blue-700 transition-colors shadow-sm mb-4">
                Pay Now
            </button>
            <p class="text-xs text-gray-500">Complete your payment securely via Midtrans.</p>
        @else
            <a href="{{ url('/') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-gray-900 text-white font-medium px-8 py-3.5 rounded-xl hover:bg-gray-800 transition-colors shadow-sm">
                Continue Shopping
            </a>
        @endif

    </div>
</div>

@if($snapToken && $order->payment_status === 'pending')
    <!-- Midtrans Snap JS -->
    @if(config('services.midtrans.is_production'))
        <script src="https://app.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
    @else
        <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
    @endif

    <script>
        document.getElementById('pay-button').onclick = function(){
            snap.pay('{{ $snapToken }}', {
                onSuccess: function(result){
                    // Redirect to finish route to verify payment from Midtrans API directly
                    window.location.href = '{{ route('checkout.finish', $order->id) }}';
                },
                onPending: function(result){
                    window.location.href = '{{ route('orders.show', $order->id) }}';
                },
                onError: function(result){
                    window.location.href = '{{ route('checkout.failed', $order->id) }}';
                },
                onClose: function(){
                    // user closed popup, stay on page
                }
            });
        };
    </script>
@endif

@endsection
