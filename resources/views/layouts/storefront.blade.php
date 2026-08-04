<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Windlight') . ' - Premium Jacket & Fashion Indonesia')</title>

    <meta name="description" content="@yield('meta_description', 'Windlight - Koleksi jaket dan fashion premium Indonesia. Elevate Your Style dengan desain minimalis berkelas.')">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('app.name', 'Windlight') }}">
    <meta property="og:title" content="@yield('title', config('app.name', 'Windlight') . ' - Premium Jacket & Fashion Indonesia')">
    <meta property="og:description" content="@yield('meta_description', 'Windlight - Koleksi jaket dan fashion premium Indonesia. Elevate Your Style dengan desain minimalis berkelas.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/windlight_black.png') }}">

    <meta name="theme-color" content="#2563eb">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.jpg') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Barlow+Condensed:wght@700;800;900&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @font-face {
            font-family: 'JerseyM54';
            src: url('/font/Jersey M54.ttf') format('truetype');
            font-weight: normal;
            font-style: normal;
            font-display: swap;
        }
    </style>
</head>
<body class="font-sans antialiased text-gray-900 bg-white flex flex-col min-h-screen">
    
    {{-- Navbar --}}
    <nav class="border-b border-gray-200 bg-white sticky top-0 z-50">
        <div class="max-w-[1440px] mx-auto px-4 lg:px-8">
            <div class="flex items-center justify-between h-[60px] md:h-[72px]">
                
                {{-- Left: Desktop Nav / Mobile Hamburger --}}
                <div class="flex-1 flex items-center justify-start">
                    {{-- Mobile menu button --}}
                    <button type="button" class="md:hidden p-2 -ml-2 text-gray-900 hover:text-black focus:outline-none" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    
                    {{-- Desktop Links --}}
                    <div class="hidden md:flex items-center gap-6">
                        <a href="{{ url('/') }}" class="text-sm font-medium text-gray-600 hover:text-black transition-colors uppercase tracking-widest">{{ __('storefront.home') }}</a>
                        <a href="{{ url('/products') }}" class="text-sm font-medium text-gray-600 hover:text-black transition-colors uppercase tracking-widest">{{ __('storefront.products') }}</a>
                        <a href="#" class="text-sm font-medium text-gray-600 hover:text-black transition-colors uppercase tracking-widest">{{ __('storefront.categories') }}</a>
                    </div>
                </div>

                {{-- Center: Logo --}}
                <div class="flex-shrink-0 flex items-center justify-center">
                    <a href="{{ url('/') }}" class="flex items-center">
                        <img src="{{ asset('images/logo_black.png') }}" alt="Windlight Logo" class="h-8 md:h-10 object-contain">
                    </a>
                </div>

                {{-- Right: Actions --}}
                <div class="flex-1 flex items-center justify-end gap-3 md:gap-5">
                    {{-- Desktop Search --}}
                    <div class="hidden md:block relative group">
                        <form action="{{ url('/products') }}" method="GET" class="relative">
                            <input type="search" name="search" placeholder="Cari..." value="{{ request('search') }}"
                                class="w-0 transition-all duration-300 ease-in-out focus:w-48 pl-0 focus:pl-8 pr-0 focus:pr-3 py-1.5 text-sm bg-transparent border-none border-b-2 focus:border-black focus:ring-0 placeholder-gray-400 group-hover:w-48 group-hover:pl-8 group-hover:border-black">
                            <button type="button" class="absolute left-0 top-1.5 p-0.5 text-gray-900 focus:outline-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </button>
                        </form>
                    </div>

                    {{-- Mobile Search Icon --}}
                    <button type="button" class="md:hidden p-1 text-gray-900 hover:text-black focus:outline-none" onclick="document.getElementById('mobile-search').classList.toggle('hidden')">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>

                    @php
                        $cartCount = app(\App\Services\CartService::class)->getCartItemCount(auth()->user(), session()->getId());
                    @endphp
                    
                    {{-- Cart Icon --}}
                    <a href="{{ route('cart.index') }}" class="relative p-1 text-gray-900 hover:text-black transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        @if($cartCount > 0)
                            <span class="absolute -top-1 -right-1 w-4 h-4 bg-black text-white text-[10px] font-bold rounded-full flex items-center justify-center">{{ $cartCount > 9 ? '9+' : $cartCount }}</span>
                        @endif
                    </a>

                    {{-- Profile / Auth --}}
                    @auth
                        <div class="relative x-dropdown hidden sm:block">
                            <button type="button" class="flex items-center gap-2 p-1 rounded-full hover:bg-gray-100 transition-colors focus:outline-none" onclick="document.getElementById('user-menu').classList.toggle('hidden')">
                                <div class="w-7 h-7 rounded-full bg-black flex items-center justify-center text-white font-serif text-sm">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                            </button>
                            <div id="user-menu" class="hidden absolute right-0 mt-3 w-48 bg-white shadow-xl border border-gray-100 py-1 z-50 rounded-sm">
                                <div class="px-4 py-3 border-b border-gray-100">
                                    <p class="text-sm font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
                                </div>
                                <a href="{{ route('orders.index') }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 hover:text-black transition-colors">{{ __('storefront.my_orders') }}</a>
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 hover:text-black transition-colors">{{ __('storefront.profile') }}</a>
                                <a href="{{ route('track.index') }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 hover:text-black transition-colors">Lacak Pesanan</a>
                                @if(auth()->user()->role === 'admin')
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 hover:text-black transition-colors">{{ __('storefront.admin_panel') }}</a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors">{{ __('storefront.logout') }}</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="hidden sm:flex items-center gap-4 ml-2 border-l border-gray-200 pl-4">
                            <a href="{{ route('login') }}" class="text-sm font-medium text-gray-500 hover:text-black transition-colors uppercase tracking-wider">{{ __('storefront.login') }}</a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>

        {{-- Mobile Search Dropdown --}}
        <div id="mobile-search" class="hidden md:hidden border-t border-gray-100 px-4 py-3 bg-white">
            <form action="{{ url('/products') }}" method="GET" class="relative">
                <input type="search" name="search" placeholder="Cari produk..." value="{{ request('search') }}"
                    class="w-full pl-10 pr-4 py-2 text-sm border border-gray-200 rounded-none bg-gray-50 focus:bg-white focus:outline-none focus:border-black focus:ring-0 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-3 top-2 w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </form>
        </div>

        {{-- Mobile Menu Dropdown --}}
        <div id="mobile-menu" class="hidden md:hidden border-t border-gray-100 bg-white absolute w-full left-0 shadow-lg">
            <div class="px-4 py-4 flex flex-col space-y-4">
                <a href="{{ url('/') }}" class="text-sm font-medium text-gray-900 uppercase tracking-widest">{{ __('storefront.home') }}</a>
                <a href="{{ url('/products') }}" class="text-sm font-medium text-gray-900 uppercase tracking-widest">{{ __('storefront.products') }}</a>
                <a href="#" class="text-sm font-medium text-gray-900 uppercase tracking-widest">{{ __('storefront.categories') }}</a>
                <a href="{{ route('track.index') }}" class="text-sm font-medium text-gray-900 uppercase tracking-widest">Lacak Pesanan</a>
                <hr class="border-gray-100">
                @auth
                    <a href="{{ route('orders.index') }}" class="text-sm font-medium text-gray-500 hover:text-black">{{ __('storefront.my_orders') }}</a>
                    <a href="{{ route('profile.edit') }}" class="text-sm font-medium text-gray-500 hover:text-black">{{ __('storefront.profile') }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-red-600">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-900 uppercase tracking-widest">{{ __('storefront.login') }}</a>
                    <a href="{{ route('register') }}" class="text-sm font-medium text-gray-900 uppercase tracking-widest">{{ __('storefront.sign_up') }}</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main class="flex-grow">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-white border-t border-gray-200 mt-20">
        <div class="max-w-[1440px] mx-auto px-4 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                <div class="md:col-span-1 flex flex-col items-start">
                    <a href="{{ url('/') }}" class="mb-6 inline-block">
                        <img src="{{ asset('images/windlight_black.png') }}" alt="Windlight Logo" class="h-20 object-contain">
                    </a>
                    <p class="text-sm text-gray-500 leading-relaxed font-light">Kemewahan minimalis dan gaya jalanan kelas atas yang dikurasi khusus untuk Anda. Tingkatkan gaya keseharian Anda dengan koleksi eksklusif kami.</p>
                </div>
                
                <div>
                    <h3 class="text-sm font-bold text-black uppercase tracking-widest mb-6">Jelajahi</h3>
                    <ul class="space-y-4">
                        <li><a href="#" class="text-sm text-gray-500 hover:text-black transition-colors">Semua Koleksi</a></li>
                        <li><a href="#" class="text-sm text-gray-500 hover:text-black transition-colors">Produk Baru</a></li>
                        <li><a href="#" class="text-sm text-gray-500 hover:text-black transition-colors">Arsip Eksklusif</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-black uppercase tracking-widest mb-6">Bantuan</h3>
                    <ul class="space-y-4">
                        <li><a href="#" class="text-sm text-gray-500 hover:text-black transition-colors">FAQ</a></li>
                        <li><a href="#" class="text-sm text-gray-500 hover:text-black transition-colors">Pengiriman & Pengembalian</a></li>
                        <li><a href="{{ route('track.index') }}" class="text-sm text-gray-500 hover:text-black transition-colors">Lacak Pesanan</a></li>
                        <li><a href="https://wa.me/6285743352981" target="_blank" class="text-sm text-gray-500 hover:text-black transition-colors">Hubungi Kami (WA)</a></li>
                        <li><a href="mailto:katewinky2827@gmail.com" target="_blank" class="text-sm text-gray-500 hover:text-black transition-colors">Hubungi Kami (Email)</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-sm font-bold text-black uppercase tracking-widest mb-6">Legal</h3>
                    <ul class="space-y-4">
                        <li><a href="#" class="text-sm text-gray-500 hover:text-black transition-colors">Syarat &amp; Ketentuan</a></li>
                        <li><a href="#" class="text-sm text-gray-500 hover:text-black transition-colors">Kebijakan Privasi</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="mt-16 pt-8 border-t border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-xs text-gray-400 uppercase tracking-widest">&copy; {{ date('Y') }} WINDLIGHT. HAK CIPTA DILINDUNGI.</p>
            </div>
        </div>
    </footer>

    <script>
        // Simple click-away listener for user dropdown and lang dropdown
        document.addEventListener('click', function(e) {
            const userMenu = document.getElementById('user-menu');
            const langMenu = document.getElementById('lang-menu');
            
            if (!e.target.closest('.x-dropdown') && userMenu && !userMenu.classList.contains('hidden')) {
                userMenu.classList.add('hidden');
            }
            if (!e.target.closest('.x-lang-dropdown') && langMenu && !langMenu.classList.contains('hidden')) {
                langMenu.classList.add('hidden');
            }
        });
    </script>
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/sw.js').then(function(registration) {
                    console.log('ServiceWorker registration successful with scope: ', registration.scope);
                }, function(err) {
                    console.log('ServiceWorker registration failed: ', err);
                });
            });
        }
    </script>
    <x-flash-toast />
</body>
</html>
