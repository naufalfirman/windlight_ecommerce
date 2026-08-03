<div class="space-y-6">

    {{-- Flash --}}
    @if(session('success'))
        <div class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 text-sm rounded-xl px-4 py-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-sm text-gray-500">
        <a href="{{ route('admin.orders.index') }}" class="hover:text-gray-700">Orders</a>
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-900 font-mono">{{ $this->order->invoice_number }}</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Order Items --}}
        <div class="lg:col-span-2 space-y-4">

            {{-- Customer Info & Address --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="text-sm font-semibold text-gray-900 mb-4">Customer & Shipping Address</h2>
                <div class="flex items-start gap-4 mb-4 pb-4 border-b border-gray-50">
                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-semibold text-sm flex-shrink-0 mt-1">
                        {{ substr($this->order->recipient_name ?? 'C', 0, 1) }}
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">{{ $this->order->recipient_name }} {!! !$this->order->user_id ? '<span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full ml-2">Guest</span>' : '' !!}</p>
                        <p class="text-sm text-gray-500">{{ $this->order->email ?? 'No Email' }}</p>
                        <p class="text-sm text-gray-500">{{ $this->order->phone ?? 'No Phone' }}</p>
                    </div>
                </div>
                <div>
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Delivery Address</h3>
                    <p class="text-sm text-gray-800 leading-relaxed">{{ $this->order->address }}</p>
                    <p class="text-sm text-gray-600">{{ $this->order->city_name }}, {{ $this->order->province_name }}</p>
                    <p class="text-sm text-gray-600">Postal Code: {{ $this->order->postal_code }}</p>
                </div>
            </div>

            {{-- Items --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h2 class="text-sm font-semibold text-gray-900">Order Items</h2>
                </div>
                <div class="divide-y divide-gray-50">
                    @foreach($this->order->items as $item)
                        <div class="flex items-center gap-4 px-6 py-4">
                            @if($item->product?->images->first())
                                <img src="{{ Storage::url($item->product->images->first()->image) }}" alt="{{ $item->product->name }}"
                                     class="w-12 h-12 rounded-xl object-cover border border-gray-100 flex-shrink-0">
                            @else
                                <div class="w-12 h-12 rounded-xl bg-gray-100 flex items-center justify-center flex-shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-gray-900 truncate">{{ $item->product?->name ?? 'Product Deleted' }}</p>
                                @if($item->size || $item->color)
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        Varian: {{ collect([$item->size, $item->color])->filter()->join(' / ') }}
                                    </p>
                                @endif
                                @if($item->buyer_note)
                                    <p class="text-xs text-blue-600 mt-0.5 bg-blue-50/50 border border-blue-100 px-2 py-1 rounded-md inline-block">
                                        <span class="font-medium">Catatan:</span> {{ $item->buyer_note }}
                                    </p>
                                @endif
                                <p class="text-sm text-gray-500 mt-1">Rp {{ number_format($item->price, 0, ',', '.') }} × {{ $item->quantity }}</p>
                            </div>
                            <p class="font-semibold text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="px-6 py-4 border-t border-gray-100 space-y-2">
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($this->order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Shipping ({{ $this->order->courier }} {{ $this->order->service }})</span>
                        <span>Rp {{ number_format($this->order->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between font-semibold text-gray-900 pt-2 border-t border-gray-100">
                        <span>Grand Total</span>
                        <span>Rp {{ number_format($this->order->grand_total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Panel --}}
        <div class="space-y-4">

            {{-- Status Card --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="text-sm font-semibold text-gray-900 mb-4">Order Status</h2>

                <div class="space-y-3">
                    @php
                        $payBadge  = ['pending' => 'bg-yellow-50 text-yellow-700', 'paid' => 'bg-green-50 text-green-700', 'failed' => 'bg-red-50 text-red-700', 'expired' => 'bg-gray-100 text-gray-600'];
                        $orderBadge = ['pending' => 'bg-yellow-50 text-yellow-700', 'processing' => 'bg-blue-50 text-blue-700', 'shipped' => 'bg-purple-50 text-purple-700', 'completed' => 'bg-green-50 text-green-700', 'cancelled' => 'bg-red-50 text-red-700'];
                        $pc = $payBadge[$this->order->payment_status] ?? 'bg-gray-100 text-gray-600';
                        $oc = $orderBadge[$this->order->order_status] ?? 'bg-gray-100 text-gray-600';
                    @endphp

                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Payment</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $pc }}">
                            {{ ucfirst($this->order->payment_status) }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Order</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $oc }}">
                            {{ ucfirst($this->order->order_status) }}
                        </span>
                    </div>
                </div>

                <div class="mt-5 pt-4 border-t border-gray-100">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Update Status</label>
                    <select wire:model.live="orderStatus" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 mb-3">
                        <option value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="shipped">Shipped</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>

                    {{-- Tracking number input (always visible when shipped or has tracking number) --}}
                    @if($orderStatus === 'shipped' || $orderStatus === 'completed' || $this->order->tracking_number)
                    <div class="mb-3">
                        <label class="block text-xs font-medium text-gray-600 mb-1.5 flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l2 2h2m2 0h6m-6 0H9m6 0l2-2V8a1 1 0 00-1-1h-3.172a1 1 0 00-.707.293l-1.414 1.414A1 1 0 0010 9H7"/></svg>
                            Nomor Resi
                            @if($orderStatus === 'shipped') <span class="text-red-500">*</span> @endif
                        </label>
                        <input type="text"
                               wire:model="trackingNumber"
                               placeholder="Masukkan nomor resi pengiriman..."
                               class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono uppercase">
                        @error('trackingNumber')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    @endif

                    <button wire:click="updateStatus" wire:loading.attr="disabled"
                            class="w-full px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-xl hover:bg-blue-700 transition-colors disabled:opacity-70">
                        <span wire:loading.remove wire:target="updateStatus">Update Status</span>
                        <span wire:loading wire:target="updateStatus">Menyimpan...</span>
                    </button>
                </div>
            </div>

            {{-- Shipping Info --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="text-sm font-semibold text-gray-900 mb-4">Shipping Info</h2>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Courier</span>
                        <span class="text-gray-900 font-medium">{{ strtoupper($this->order->courier ?? '—') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Service</span>
                        <span class="text-gray-900">{{ $this->order->service ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Tracking No.</span>
                        <span class="text-gray-900 font-mono text-xs">{{ $this->order->tracking_number ?? '—' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Order Date</span>
                        <span class="text-gray-900">{{ $this->order->created_at->format('d M Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>