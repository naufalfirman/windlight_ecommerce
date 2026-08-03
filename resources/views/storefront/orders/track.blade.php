@extends('layouts.storefront')

@section('content')
<div class="bg-gray-50/30 min-h-screen flex items-center justify-center py-12">
    <div class="max-w-md w-full px-4">
        
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Lacak Pesanan</h1>
            <p class="text-gray-500">Masukkan Nomor Invoice dan Email yang Anda gunakan saat checkout untuk melihat status pesanan.</p>
        </div>

        @if(session('error'))
            <div class="mb-6 flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 text-sm rounded-xl px-4 py-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="mb-6 flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 text-sm rounded-xl px-4 py-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('success') }}
            </div>
        @endif

        @if(isset($order) && $order)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6 text-center">
                <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Pesanan Ditemukan!</h3>
                <p class="text-gray-500 mb-6">Faktur: <span class="font-mono text-gray-900 font-semibold">{{ $order->invoice_number }}</span></p>
                <a href="{{ route('orders.show', $order->id) }}" class="w-full inline-flex items-center justify-center bg-blue-600 text-white font-medium px-6 py-3 rounded-xl hover:bg-blue-700 transition-colors shadow-sm">
                    Lihat Detail Pesanan
                </a>
            </div>
        @else
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8">
                <form action="{{ route('track.process') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Invoice</label>
                        <input type="text" name="invoice_number" required value="{{ old('invoice_number', $invoice ?? '') }}" placeholder="Contoh: INV-20231010-XXXXXX" class="w-full px-4 py-3 rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm bg-gray-50 focus:bg-white transition-colors uppercase">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Email / Nomor HP</label>
                        <input type="text" name="contact" required value="{{ old('contact', $email ?? '') }}" placeholder="Email atau nomor HP saat checkout" class="w-full px-4 py-3 rounded-xl border-gray-200 focus:border-blue-500 focus:ring-blue-500 text-sm bg-gray-50 focus:bg-white transition-colors">
                    </div>
                    <button type="submit" class="w-full flex items-center justify-center gap-2 bg-blue-600 text-white font-medium px-6 py-3.5 rounded-xl hover:bg-blue-700 transition-colors shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        Lacak Pesanan
                    </button>
                </form>
            </div>
        @endif

    </div>
</div>
@endsection
