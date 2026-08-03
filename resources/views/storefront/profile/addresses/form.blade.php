<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ isset($address) ? 'Edit Address' : 'Add New Address' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <form method="POST" action="{{ isset($address) ? route('addresses.update', $address) : route('addresses.store') }}" class="space-y-6">
                    @csrf
                    @if(isset($address))
                        @method('PUT')
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="recipient_name" value="Recipient Name" />
                            <x-text-input id="recipient_name" name="recipient_name" type="text" class="mt-1 block w-full" :value="old('recipient_name', $address->recipient_name ?? '')" required autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('recipient_name')" />
                        </div>

                        <div>
                            <x-input-label for="phone" value="Phone Number" />
                            <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $address->phone ?? '')" required />
                            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="province" value="Province" />
                            <select id="province" name="province" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="">Select Province</option>
                                @foreach($provinces as $province)
                                    <option value="{{ $province['province'] }}" data-id="{{ $province['province_id'] }}" {{ old('province', $address->province ?? '') == $province['province'] ? 'selected' : '' }}>
                                        {{ $province['province'] }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('province')" />
                        </div>

                        <div>
                            <x-input-label for="city" value="City" />
                            <select id="city" name="city" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="{{ old('city', $address->city ?? '') }}">{{ old('city', $address->city ?? 'Select City') }}</option>
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('city')" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="district" value="District (Kecamatan)" />
                            <x-text-input id="district" name="district" type="text" class="mt-1 block w-full" :value="old('district', $address->district ?? '')" />
                            <x-input-error class="mt-2" :messages="$errors->get('district')" />
                        </div>

                        <div>
                            <x-input-label for="postal_code" value="Postal Code" />
                            <x-text-input id="postal_code" name="postal_code" type="text" class="mt-1 block w-full" :value="old('postal_code', $address->postal_code ?? '')" required />
                            <x-input-error class="mt-2" :messages="$errors->get('postal_code')" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="address" value="Complete Address" />
                        <textarea id="address" name="address" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>{{ old('address', $address->address ?? '') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('address')" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Save Address') }}</x-primary-button>
                        <a href="{{ route('addresses.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const provinceSelect = document.getElementById('province');
            const citySelect = document.getElementById('city');

            provinceSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const provinceId = selectedOption.getAttribute('data-id');

                citySelect.innerHTML = '<option value="">Loading...</option>';

                if (provinceId) {
                    fetch(`/checkout/cities?province_id=${provinceId}`)
                        .then(response => response.json())
                        .then(data => {
                            citySelect.innerHTML = '<option value="">Select City</option>';
                            data.forEach(city => {
                                const option = document.createElement('option');
                                option.value = city.city_name;
                                option.textContent = city.type + ' ' + city.city_name;
                                citySelect.appendChild(option);
                            });
                        });
                } else {
                    citySelect.innerHTML = '<option value="">Select City</option>';
                }
            });
        });
    </script>
</x-app-layout>
