@extends('layouts.storefront')

@section('content')
<div class="bg-gray-50/30 min-h-screen py-8 sm:py-12">
    <div class="max-w-5xl mx-auto px-4 lg:px-8">
        
        <div class="mb-8 flex items-center gap-4 text-sm font-medium text-gray-500">
            @if(auth()->check())
                <a href="{{ route('orders.index') }}" class="hover:text-blue-600 transition-colors">Pesanan Saya</a>
            @else
                <a href="{{ route('track.index') }}" class="hover:text-blue-600 transition-colors">Lacak Pesanan</a>
            @endif
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-gray-900">Invoice {{ $order->invoice_number }}</span>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Order Details</h1>
            
            {{-- Action Buttons --}}
            @if($order->payment_status === 'pending' && $order->snap_token)
                <div class="mt-6 flex gap-2">
                    <a href="{{ auth()->check() ? route('orders.index') : route('track.index') }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 text-sm font-medium rounded-xl transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Kembali
                    </a>
                    <button id="pay-button" class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                        Bayar Sekarang (Rp {{ number_format($order->grand_total, 0, ',', '.') }})
                    </button>
                </div>

                {{-- Midtrans Snap JS --}}
                @if(config('services.midtrans.is_production'))
                    <script src="https://app.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
                @else
                    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
                @endif

                <script>
                    document.getElementById('pay-button').onclick = function(){
                        snap.pay('{{ $order->snap_token }}', {
                            onSuccess: function(result){
                                window.location.href = '{{ route('checkout.finish', $order->id) }}';
                            },
                            onPending: function(result){
                                window.location.reload();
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
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <div class="lg:col-span-2 space-y-6">
                {{-- Order Items --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                        <h2 class="text-sm font-semibold text-gray-900">Products Ordered</h2>
                    </div>
                    <div class="divide-y divide-gray-50">
                        @foreach($order->items as $item)
                            <div class="p-6 flex flex-col sm:flex-row sm:items-center gap-4">
                                @if($item->product?->images->first())
                                    <img src="{{ Storage::url($item->product->images->first()->image) }}" alt="{{ $item->product->name }}" class="w-20 h-20 rounded-xl object-cover border border-gray-100">
                                @else
                                    <div class="w-20 h-20 rounded-xl bg-gray-100 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                    </div>
                                @endif
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-medium text-gray-900">{{ $item->product?->name ?? 'Deleted Product' }}</h3>
                                    @if($item->size || $item->color)
                                        <p class="text-xs text-gray-500 mt-1">
                                            Varian: {{ collect([$item->size, $item->color])->filter()->join(' / ') }}
                                        </p>
                                    @endif
                                    @if($item->buyer_note)
                                        <p class="text-xs text-blue-600 mt-1 bg-blue-50/50 border border-blue-100 px-2 py-1 rounded-md inline-block">
                                            <span class="font-medium">Catatan:</span> {{ $item->buyer_note }}
                                        </p>
                                    @endif
                                    <p class="text-sm text-gray-500 mt-1.5">Rp {{ number_format($item->price, 0, ',', '.') }} × {{ $item->quantity }}</p>
                                </div>
                                <div class="text-right mt-2 sm:mt-0">
                                    <p class="font-bold text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Shipping Details --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
                        <h2 class="text-sm font-semibold text-gray-900">Informasi Pengiriman</h2>
                        @if($order->tracking_number)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-50 text-blue-700 text-xs font-semibold rounded-lg font-mono border border-blue-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l2 2h2m2 0h6m-6 0H9m6 0l2-2V8a1 1 0 00-1-1h-3.172a1 1 0 00-.707.293l-1.414 1.414A1 1 0 0010 9H7"/></svg>
                                RESI: {{ $order->tracking_number }}
                            </span>
                        @endif
                    </div>
                    <div class="p-6">
                        <div class="mb-4">
                            <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mb-1">Penerima</p>
                            <p class="font-medium text-gray-900">{{ $order->recipient_name }}</p>
                            <p class="text-sm text-gray-600">{{ $order->phone }}</p>
                        </div>
                        <div class="mb-4">
                            <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mb-1">Alamat</p>
                            <p class="text-sm text-gray-900">{{ $order->address }}</p>
                            <p class="text-sm text-gray-600">{{ $order->city_name }}, {{ $order->province_name }} {{ $order->postal_code }}</p>
                        </div>
                        <div class="mb-4">
                            <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mb-1">Kurir</p>
                            <p class="text-sm text-gray-900 uppercase font-medium">{{ $order->courier }} - {{ $order->service }}</p>
                        </div>

                        {{-- Tracking Number --}}
                        @if($order->tracking_number && in_array($order->order_status, ['shipped', 'completed']))
                            <div class="mt-2 w-full flex items-center justify-between px-4 py-3 bg-gray-50 border border-gray-100 rounded-xl cursor-pointer hover:bg-gray-100 transition-colors group" onclick="navigator.clipboard.writeText('{{ $order->tracking_number }}').then(() => alert('Nomor resi berhasil disalin!'))">
                                <div>
                                    <p class="text-xs text-gray-500 font-semibold mb-0.5">Nomor Resi</p>
                                    <p class="text-sm font-mono font-bold text-gray-900">{{ $order->tracking_number }}</p>
                                </div>
                                <div class="text-blue-600 bg-blue-50 p-2 rounded-lg group-hover:bg-blue-100 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8n-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            </div>
                        @elseif(in_array($order->order_status, ['processing']))
                            <div class="mt-2 w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-yellow-50 border border-yellow-100 text-yellow-700 text-sm rounded-xl">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                Pesanan sedang diproses, nomor resi akan tersedia setelah barang dikirim.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Right Panel: Status & Summary --}}
            <div class="space-y-6">
                
                {{-- Status Tracking --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                        <h2 class="text-sm font-semibold text-gray-900">Order Status</h2>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-500">Payment Status</span>
                                @php
                                    $payBadge = ['pending' => 'bg-yellow-50 text-yellow-700', 'paid' => 'bg-green-50 text-green-700', 'failed' => 'bg-red-50 text-red-700', 'expired' => 'bg-gray-100 text-gray-600'];
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium {{ $payBadge[$order->payment_status] ?? 'bg-gray-50 text-gray-700' }}">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-500">Delivery Status</span>
                                @php
                                    $ordBadge = ['pending' => 'bg-yellow-50 text-yellow-700', 'processing' => 'bg-blue-50 text-blue-700', 'shipped' => 'bg-purple-50 text-purple-700', 'completed' => 'bg-green-50 text-green-700', 'cancelled' => 'bg-red-50 text-red-700'];
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium {{ $ordBadge[$order->order_status] ?? 'bg-gray-50 text-gray-700' }}">
                                    {{ ucfirst($order->order_status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Payment Summary --}}
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                        <h2 class="text-sm font-semibold text-gray-900">Payment Summary</h2>
                    </div>
                    <div class="p-6 space-y-3">
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>Subtotal</span>
                            <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>Shipping Cost</span>
                            <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                        </div>
                        <div class="border-t border-gray-100 pt-3 mt-3">
                            <div class="flex justify-between items-center">
                                <span class="font-semibold text-gray-900">Grand Total</span>
                                <span class="text-xl font-bold text-gray-900">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>


@endsection
