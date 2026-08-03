<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('My Addresses') }}
            </h2>
            <a href="{{ route('addresses.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Add New Address
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if (session('success'))
                <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50" role="alert">
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @if($addresses->isEmpty())
                <div class="p-8 bg-white shadow sm:rounded-lg text-center">
                    <p class="text-gray-500">You don't have any saved addresses yet.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($addresses as $address)
                        <div class="p-6 bg-white shadow sm:rounded-lg border border-gray-100 flex flex-col">
                            <div class="flex-1">
                                <h3 class="text-lg font-bold text-gray-900">{{ $address->recipient_name }}</h3>
                                <p class="text-sm font-medium text-gray-500 mb-4">{{ $address->phone }}</p>
                                
                                <p class="text-sm text-gray-700">{{ $address->address }}</p>
                                <p class="text-sm text-gray-700">{{ $address->district ? $address->district . ', ' : '' }}{{ $address->city }}</p>
                                <p class="text-sm text-gray-700">{{ $address->province }}, {{ $address->postal_code }}</p>
                            </div>
                            
                            <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-gray-100">
                                <a href="{{ route('addresses.edit', $address) }}" class="text-sm text-blue-600 hover:text-blue-900 font-medium">Edit</a>
                                <form action="{{ route('addresses.destroy', $address) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this address?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm text-red-600 hover:text-red-900 font-medium">Delete</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
