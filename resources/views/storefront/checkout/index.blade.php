@extends('layouts.storefront')

@section('content')
<div class="bg-gray-50/30 min-h-screen py-8 sm:py-12" x-data="checkoutForm()">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        
        <div class="mb-8 flex items-center gap-4 text-sm font-medium text-gray-500">
            <a href="{{ route('cart.index') }}" class="hover:text-blue-600 transition-colors">Cart</a>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-gray-900">Checkout</span>
        </div>

        <h1 class="text-3xl font-bold text-gray-900 mb-8">Checkout</h1>

        @if(session('error'))
            <div class="mb-6 flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 text-sm rounded-xl px-4 py-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form" class="flex flex-col lg:flex-row gap-8">
            @csrf
            <input type="hidden" name="province_name" x-model="provinceName">
            <input type="hidden" name="city_name" x-model="cityName">
            <input type="hidden" name="shipping_service" x-model="shippingService">
            <input type="hidden" name="shipping_cost" x-model="shippingCost">

            {{-- Checkout Form --}}
            <div class="flex-1 space-y-6">
                
                {{-- Shipping Details --}}
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-gray-900 mb-6">Shipping Information</h2>
                    @if($addresses->isNotEmpty())
                    <div class="mb-6 p-4 bg-blue-50/70 rounded-xl border border-blue-100">
                        <p class="text-sm font-semibold text-blue-800 mb-3">📍 Use a Saved Address</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($addresses as $addr)
                                <button type="button" onclick="fillAddress({{ $addr->toJson() }})"
                                    class="text-left p-3 rounded-xl border border-blue-200 bg-white hover:border-blue-500 hover:shadow-sm transition-all">
                                    <p class="text-sm font-semibold text-gray-900">{{ $addr->recipient_name }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5 leading-relaxed">{{ $addr->address }}, {{ $addr->city }}</p>
                                </button>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Recipient Name <span class="text-red-500">*</span></label>
                            <input type="text" name="recipient_name" required value="{{ old('recipient_name', auth()->check() ? auth()->user()->name : '') }}" class="w-full px-4 py-2.5 rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm bg-gray-50 focus:bg-white transition-colors">
                        </div>
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number <span class="text-red-500">*</span></label>
                            <input type="text" name="phone" required value="{{ old('phone') }}" class="w-full px-4 py-2.5 rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm bg-gray-50 focus:bg-white transition-colors">
                        </div>
                        
                        @if(!auth()->check())
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email Address <span class="text-red-500">*</span> <span class="text-xs font-normal text-gray-500">(Required for guest checkout to track your order)</span></label>
                            <input type="email" name="email" required value="{{ old('email') }}" class="w-full px-4 py-2.5 rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm bg-gray-50 focus:bg-white transition-colors">
                        </div>
                        @endif

                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Province <span class="text-red-500">*</span></label>
                            <select name="province_id" x-model="provinceId" @change="loadCities" required class="w-full px-4 py-2.5 rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm bg-gray-50 focus:bg-white transition-colors">
                                <option value="">Select Province</option>
                                @foreach($provinces as $province)
                                    <option value="{{ $province['province_id'] }}" data-name="{{ $province['province'] }}">{{ $province['province'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 mb-2">City/Regency <span class="text-red-500">*</span></label>
                            <select name="city_id" x-model="cityId" @change="onCitySelected" :disabled="!cities.length" required class="w-full px-4 py-2.5 rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm bg-gray-50 focus:bg-white transition-colors disabled:opacity-50">
                                <option value="">Select City</option>
                                <template x-for="city in cities" :key="city.city_id">
                                    <option :value="city.city_id" x-text="city.type + ' ' + city.city_name" :data-name="city.type + ' ' + city.city_name"></option>
                                </template>
                            </select>
                        </div>

                        <div class="col-span-2 md:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Postal Code <span class="text-red-500">*</span></label>
                            <input type="text" name="postal_code" x-model="postalCode" required class="w-full px-4 py-2.5 rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm bg-gray-50 focus:bg-white transition-colors">
                        </div>

                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Complete Address <span class="text-red-500">*</span></label>
                            <textarea name="address" rows="3" required class="w-full px-4 py-2.5 rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm bg-gray-50 focus:bg-white transition-colors">{{ old('address') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Shipping Options --}}
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm" x-show="cityId">
                    <h2 class="text-lg font-bold text-gray-900 mb-6">Shipping Courier</h2>
                    
                    <div class="grid grid-cols-3 gap-4 mb-6">
                        <label class="cursor-pointer">
                            <input type="radio" name="courier" value="jne" x-model="courier" @change="loadCosts" class="peer sr-only">
                            <div class="px-4 py-3 rounded-xl border border-gray-200 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-700 text-center font-semibold text-gray-600 transition-colors">JNE</div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="courier" value="pos" x-model="courier" @change="loadCosts" class="peer sr-only">
                            <div class="px-4 py-3 rounded-xl border border-gray-200 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-700 text-center font-semibold text-gray-600 transition-colors">POS</div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="courier" value="tiki" x-model="courier" @change="loadCosts" class="peer sr-only">
                            <div class="px-4 py-3 rounded-xl border border-gray-200 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-700 text-center font-semibold text-gray-600 transition-colors">TIKI</div>
                        </label>
                    </div>

                    {{-- Cost Options --}}
                    <div x-show="isLoadingCosts" class="py-4 text-center text-sm text-gray-500">
                        Calculating shipping costs...
                    </div>
                    
                    <div x-show="shippingOptions.length > 0 && !isLoadingCosts" class="space-y-3">
                        <template x-for="(option, index) in shippingOptions" :key="index">
                            <label class="flex items-center justify-between p-4 rounded-xl border cursor-pointer transition-colors" :class="selectedService === option.service ? 'border-blue-600 bg-blue-50' : 'border-gray-200 hover:bg-gray-50'">
                                <div class="flex items-center gap-3">
                                    <input type="radio" :value="option.service" x-model="selectedService" @change="selectShipping(option)" class="text-blue-600 focus:ring-blue-500 w-4 h-4">
                                    <div>
                                        <p class="font-medium text-gray-900" x-text="option.service + ' - ' + option.description"></p>
                                        <p class="text-xs text-gray-500" x-text="'Est: ' + option.cost[0].etd + ' days'"></p>
                                    </div>
                                </div>
                                <span class="font-semibold text-gray-900" x-text="'Rp ' + formatRupiah(option.cost[0].value)"></span>
                            </label>
                        </template>
                    </div>

                    <div x-show="!isLoadingCosts && courier && shippingOptions.length === 0" class="py-4 text-center text-sm text-red-500">
                        No shipping options available for this destination.
                    </div>
                </div>

            </div>

            {{-- Order Summary --}}
            <div class="w-full lg:w-96 flex-shrink-0">
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm sticky top-24">
                    <h3 class="text-lg font-bold text-gray-900 mb-6">Your Order</h3>
                    
                    <div class="space-y-5 mb-6 max-h-[400px] overflow-y-auto pr-2">
                        @foreach($cartItems as $item)
                            <div class="flex flex-col gap-2">
                                <div class="flex gap-4">
                                    <div class="w-16 h-16 rounded-lg bg-gray-50 overflow-hidden flex-shrink-0 border border-gray-100 relative">
                                        @if($item->product->images->first())
                                            <img src="{{ Storage::url($item->product->images->first()->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                        @endif
                                        <span class="absolute -top-2 -right-2 bg-gray-500 text-white text-[10px] w-5 h-5 flex items-center justify-center rounded-full font-bold">{{ $item->quantity }}</span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-sm font-medium text-gray-900 truncate">{{ $item->product->name }}</h4>
                                        @if($item->size || $item->color)
                                            <p class="text-xs text-gray-500">
                                                Varian: {{ collect([$item->size, $item->color])->filter()->join(' / ') }}
                                            </p>
                                        @endif
                                        <p class="text-xs text-gray-500 mt-0.5">Rp {{ number_format($item->price, 0, ',', '.') }} x {{ $item->quantity }}</p>
                                    </div>
                                </div>
                                <div class="mt-1">
                                    <input type="text" name="notes[{{ $item->id }}]" value="{{ $item->buyer_note }}" placeholder="Pesan untuk penjual (Opsional)" class="w-full px-3 py-1.5 text-xs rounded-lg border-gray-200 focus:border-blue-500 focus:ring-blue-500">
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="space-y-3 text-sm text-gray-600 border-t border-gray-100 pt-6 mb-6">
                        <div class="flex justify-between">
                            <span>Subtotal</span>
                            <span class="font-medium text-gray-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Shipping Weight</span>
                            <span class="font-medium text-gray-900">{{ $totalWeight }} gr</span>
                        </div>
                        <div class="flex justify-between text-blue-600 font-medium" x-show="shippingCost > 0" x-cloak>
                            <span>Shipping (<span x-text="courier.toUpperCase()"></span> - <span x-text="shippingService"></span>)</span>
                            <span x-text="'Rp ' + formatRupiah(shippingCost)"></span>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-4 mb-8">
                        <div class="flex justify-between items-center">
                            <span class="text-base font-bold text-gray-900">Grand Total</span>
                            <span class="text-xl font-bold text-gray-900" x-text="'Rp ' + formatRupiah({{ $subtotal }} + shippingCost)"></span>
                        </div>
                    </div>

                    <button type="submit" :disabled="!isFormValid" class="w-full flex items-center justify-center gap-2 bg-blue-600 text-white font-medium px-6 py-3.5 rounded-xl hover:bg-blue-700 transition-colors shadow-sm disabled:opacity-50 disabled:cursor-not-allowed">
                        Place Order & Pay
                    </button>
                    <p class="text-xs text-gray-500 text-center mt-4">You will be redirected to the secure payment gateway.</p>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Alpine.js for Checkout Logic --}}
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script>
    function checkoutForm() {
        return {
            provinceId: '',
            provinceName: '',
            cityId: '',
            cityName: '',
            postalCode: '',
            cities: [],
            courier: '',
            shippingOptions: [],
            selectedService: '',
            shippingService: '',
            shippingCost: 0,
            totalWeight: {{ $totalWeight }},
            isLoadingCosts: false,

            get isFormValid() {
                return this.provinceId !== '' && 
                       this.cityId !== '' && 
                       this.shippingCost > 0 &&
                       this.shippingService !== '';
            },

            formatRupiah(number) {
                return new Intl.NumberFormat('id-ID').format(number);
            },

            async loadCities() {
                this.cityId = '';
                this.cities = [];
                this.resetShipping();
                
                // Get province name
                const select = document.querySelector('select[name="province_id"]');
                this.provinceName = select.options[select.selectedIndex].getAttribute('data-name') || '';

                if (!this.provinceId) return;

                try {
                    const response = await fetch(`/checkout/cities?province_id=${this.provinceId}`);
                    this.cities = await response.json();
                } catch (error) {
                    console.error('Error fetching cities:', error);
                }
            },

            onCitySelected() {
                this.resetShipping();
                
                const select = document.querySelector('select[name="city_id"]');
                const selectedOption = select.options[select.selectedIndex];
                this.cityName = selectedOption ? selectedOption.getAttribute('data-name') || '' : '';
                
                // Try auto-fill postal code
                const city = this.cities.find(c => c.city_id == this.cityId);
                if (city) {
                    this.postalCode = city.postal_code;
                }
                
                if (this.courier) {
                    this.loadCosts();
                }
            },

            async loadCosts() {
                if (!this.cityId || !this.courier) return;
                
                this.resetShipping(false);
                this.isLoadingCosts = true;

                try {
                    const response = await fetch(`/checkout/cost`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            destination: this.cityId,
                            weight: this.totalWeight,
                            courier: this.courier
                        })
                    });
                    
                    const data = await response.json();
                    if (data.length > 0 && data[0].costs) {
                        this.shippingOptions = data[0].costs;
                    }
                } catch (error) {
                    console.error('Error fetching costs:', error);
                } finally {
                    this.isLoadingCosts = false;
                }
            },

            selectShipping(option) {
                this.shippingService = option.service;
                this.shippingCost = option.cost[0].value;
            },

            resetShipping(resetCourier = true) {
                if (resetCourier) this.courier = '';
                this.shippingOptions = [];
                this.selectedService = '';
                this.shippingService = '';
                this.shippingCost = 0;
            }
        }
    }
</script>

<script>
    function fillAddress(addr) {
        // Fill plain text fields
        document.querySelector('[name="recipient_name"]').value = addr.recipient_name;
        document.querySelector('[name="phone"]').value = addr.phone;
        document.querySelector('[name="postal_code"]') && (document.querySelector('[name="postal_code"]').value = addr.postal_code);
        document.querySelector('[name="address"]').value = addr.address;

        // Fill postal_code via Alpine if it's x-model bound
        const provinceSelect = document.querySelector('[name="province_id"]');
        // Find the province option by name and select it, then trigger change
        Array.from(provinceSelect.options).forEach(opt => {
            if (opt.dataset.name === addr.province || opt.text === addr.province) {
                opt.selected = true;
            }
        });
        provinceSelect.dispatchEvent(new Event('change'));

        // Wait for cities to load, then select the matching city
        const checkCity = setInterval(() => {
            const citySelect = document.querySelector('[name="city_id"]');
            const matchFound = Array.from(citySelect.options).some(opt => {
                if (opt.text.includes(addr.city)) {
                    opt.selected = true;
                    citySelect.dispatchEvent(new Event('change'));
                    return true;
                }
            });
            if (matchFound) clearInterval(checkCity);
        }, 500);
    }
</script>
@endsection
