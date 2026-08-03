@extends('layouts.storefront')

@section('content')
<div class="bg-gray-50/30 min-h-screen py-8 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        
        <h1 class="text-3xl font-bold text-gray-900 mb-8">My Orders</h1>

        @if($orders->isEmpty())
            <div class="bg-white rounded-2xl p-16 text-center border border-gray-100 shadow-sm flex flex-col items-center">
                <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">No orders yet</h3>
                <p class="text-gray-500 max-w-md mx-auto mb-8">You haven't placed any orders yet. Browse our products and start shopping.</p>
                <a href="{{ url('/products') }}" class="inline-flex items-center px-6 py-3 text-sm font-medium text-white bg-blue-600 rounded-xl hover:bg-blue-700 transition-colors shadow-sm">
                    Start Shopping
                </a>
            </div>
        @else
            <div class="space-y-6">
                @foreach($orders as $order)
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                        {{-- Header --}}
                        <div class="bg-gray-50/50 px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-gray-100">
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Invoice Number</p>
                                <p class="font-mono font-medium text-gray-900">{{ $order->invoice_number }}</p>
                            </div>
                            <div class="flex items-center gap-4 text-sm">
                                <div>
                                    <p class="text-gray-500 mb-1">Order Date</p>
                                    <p class="font-medium text-gray-900">{{ $order->created_at->format('d M Y') }}</p>
                                </div>
                                <div class="hidden sm:block w-px h-8 bg-gray-200"></div>
                                <div>
                                    <p class="text-gray-500 mb-1">Total Amount</p>
                                    <p class="font-medium text-gray-900">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- Body --}}
                        <div class="p-6 flex flex-col sm:flex-row gap-6 items-start sm:items-center justify-between">
                            
                            {{-- Items snippet --}}
                            <div class="flex-1 min-w-0">
                                @php
                                    $firstItem = $order->items->first();
                                    $otherItemsCount = $order->items->count() - 1;
                                @endphp
                                @if($firstItem)
                                    <div class="flex items-center gap-4">
                                        @if($firstItem->product?->images->first())
                                            <img src="{{ Storage::url($firstItem->product->images->first()->image) }}" alt="{{ $firstItem->product->name }}" class="w-16 h-16 rounded-xl object-cover border border-gray-100">
                                        @else
                                            <div class="w-16 h-16 rounded-xl bg-gray-100 flex items-center justify-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                            </div>
                                        @endif
                                        <div class="flex-1 min-w-0">
                                            <p class="font-medium text-gray-900 truncate">{{ $firstItem->product?->name ?? 'Deleted Product' }}</p>
                                            <p class="text-sm text-gray-500 mt-0.5">{{ $firstItem->quantity }} item(s)</p>
                                            @if($otherItemsCount > 0)
                                                <p class="text-xs text-gray-500 mt-1">+ {{ $otherItemsCount }} other item(s)</p>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </div>

                            {{-- Status & Actions --}}
                            <div class="flex flex-col sm:items-end gap-3 w-full sm:w-auto">
                                <div class="flex items-center gap-2">
                                    @php
                                        $payBadge = ['pending' => 'bg-yellow-50 text-yellow-700 border-yellow-200', 'paid' => 'bg-green-50 text-green-700 border-green-200', 'failed' => 'bg-red-50 text-red-700 border-red-200', 'expired' => 'bg-gray-50 text-gray-700 border-gray-200'];
                                        $ordBadge = ['pending' => 'bg-yellow-50 text-yellow-700 border-yellow-200', 'processing' => 'bg-blue-50 text-blue-700 border-blue-200', 'shipped' => 'bg-purple-50 text-purple-700 border-purple-200', 'completed' => 'bg-green-50 text-green-700 border-green-200', 'cancelled' => 'bg-red-50 text-red-700 border-red-200'];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium border {{ $payBadge[$order->payment_status] ?? 'bg-gray-50 text-gray-700 border-gray-200' }}">
                                        Payment: {{ ucfirst($order->payment_status) }}
                                    </span>
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium border {{ $ordBadge[$order->order_status] ?? 'bg-gray-50 text-gray-700 border-gray-200' }}">
                                        Order: {{ ucfirst($order->order_status) }}
                                    </span>
                                </div>
                                <a href="{{ route('orders.show', $order) }}" class="w-full sm:w-auto text-center px-5 py-2.5 bg-white border border-gray-200 text-gray-900 text-sm font-medium rounded-xl hover:bg-gray-50 hover:text-blue-600 transition-colors">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach

                @if($orders->hasPages())
                    <div class="mt-8">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>
        @endif

    </div>
</div>
@endsection
