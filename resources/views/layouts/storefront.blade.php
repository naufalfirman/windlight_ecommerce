<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Windlight') }}</title>

    <meta name="theme-color" content="#2563eb">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/icons/icon-192x192.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900 bg-white flex flex-col min-h-screen">
    
    {{-- Navbar --}}
    <nav class="border-b border-gray-100 bg-white sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 lg:px-8">
            <div class="flex items-center justify-between h-16">
                {{-- Logo & Desktop Nav --}}
                <div class="flex items-center gap-8">
                    <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                        <img src="{{ asset('images/logo.jpg') }}" alt="Windlight Logo" class="w-9 h-9 rounded-xl object-cover">
                        <span class="text-xl font-bold tracking-tight text-gray-900">Windlight</span>
                    </a>
                    
                    <div class="hidden md:flex items-center gap-6">
                        <a href="{{ url('/') }}" class="text-sm font-medium text-gray-600 hover:text-blue-600 transition-colors">{{ __('storefront.home') }}</a>
                        <a href="{{ url('/products') }}" class="text-sm font-medium text-gray-600 hover:text-blue-600 transition-colors">{{ __('storefront.products') }}</a>
                        <a href="#" class="text-sm font-medium text-gray-600 hover:text-blue-600 transition-colors">{{ __('storefront.categories') }}</a>
                    </div>
                </div>

                {{-- Right Actions --}}
                <div class="flex items-center gap-3 md:gap-4">
                    <div class="hidden sm:block relative">
                        <form action="{{ url('/products') }}" method="GET">
                            <input type="search" name="search" placeholder="{{ __('storefront.search') }}" value="{{ request('search') }}"
                                class="pl-9 pr-4 py-2 w-56 text-sm border border-gray-200 rounded-full bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </form>
                    </div>

                    {{-- Language Switcher --}}
                    <div class="relative x-lang-dropdown">
                        @php $currentLocale = app()->getLocale(); @endphp
                        <button type="button"
                                onclick="document.getElementById('lang-menu').classList.toggle('hidden')"
                                class="flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            @if($currentLocale === 'id')
                                <span>🇮🇩</span> <span class="hidden sm:inline">ID</span>
                            @else
                                <span>🇬🇧</span> <span class="hidden sm:inline">EN</span>
                            @endif
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div id="lang-menu" class="hidden absolute right-0 mt-2 w-36 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-50">
                            <a href="{{ route('lang.switch', 'id') }}"
                               class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 {{ $currentLocale === 'id' ? 'font-semibold text-blue-600' : '' }}">
                                <span>🇮🇩</span> Indonesia
                            </a>
                            <a href="{{ route('lang.switch', 'en') }}"
                               class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 {{ $currentLocale === 'en' ? 'font-semibold text-blue-600' : '' }}">
                                <span>🇬🇧</span> English
                            </a>
                        </div>
                    </div>

                    @php
                        $cartCount = app(\App\Services\CartService::class)->getCartItemCount(auth()->user(), session()->getId());
                    @endphp
                    <a href="{{ route('track.index') }}" class="text-sm font-medium text-gray-600 hover:text-blue-600 transition-colors hidden sm:block">
                        Lacak Pesanan
                    </a>
                    
                    <a href="{{ route('cart.index') }}" class="relative p-2 text-gray-600 hover:text-blue-600 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        @if($cartCount > 0)
                            <span class="absolute top-1 right-1 w-4 h-4 bg-blue-600 text-white text-[10px] font-bold rounded-full flex items-center justify-center ring-2 ring-white">{{ $cartCount > 9 ? '9+' : $cartCount }}</span>
                        @endif
                    </a>

                    @auth
                        <div class="relative x-dropdown">
                            <button type="button" class="flex items-center gap-2 p-1 rounded-full hover:bg-gray-50 transition-colors focus:outline-none" onclick="document.getElementById('user-menu').classList.toggle('hidden')">
                                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-semibold text-sm">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                            </button>
                            <div id="user-menu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-50">
                                <div class="px-4 py-3 border-b border-gray-50">
                                    <p class="text-sm font-medium text-gray-900 truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
                                </div>
                                <a href="{{ route('orders.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">{{ __('storefront.my_orders') }}</a>
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">{{ __('storefront.profile') }}</a>
                                @if(auth()->user()->role === 'admin')
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">{{ __('storefront.admin_panel') }}</a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">{{ __('storefront.logout') }}</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="hidden sm:flex items-center gap-4">
                            <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">{{ __('storefront.login') }}</a>
                            <a href="{{ route('register') }}" class="text-sm font-medium text-white bg-blue-600 px-4 py-2 rounded-xl hover:bg-blue-700 transition-colors">{{ __('storefront.sign_up') }}</a>
                        </div>
                    @endauth
                    
                    {{-- Mobile menu button --}}
                    <button type="button" class="md:hidden p-2 text-gray-600 hover:text-gray-900">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main class="flex-grow">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-50 border-t border-gray-100 mt-20">
        <div class="max-w-7xl mx-auto px-4 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="md:col-span-1">
                    <a href="{{ url('/') }}" class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 rounded-xl bg-blue-600 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <span class="text-xl font-bold tracking-tight text-gray-900">Windlight</span>
                    </a>
                    <p class="text-sm text-gray-500">Your one-stop destination for the best products at unbeatable prices.</p>
                </div>
                
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-4">Shop</h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-sm text-gray-500 hover:text-blue-600">All Products</a></li>
                        <li><a href="#" class="text-sm text-gray-500 hover:text-blue-600">New Arrivals</a></li>
                        <li><a href="#" class="text-sm text-gray-500 hover:text-blue-600">Discounts</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-4">Support</h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-sm text-gray-500 hover:text-blue-600">FAQ</a></li>
                        <li><a href="#" class="text-sm text-gray-500 hover:text-blue-600">Shipping Info</a></li>
                        <li><a href="#" class="text-sm text-gray-500 hover:text-blue-600">Returns</a></li>
                        <li><a href="#" class="text-sm text-gray-500 hover:text-blue-600">Contact Us</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-4">Legal</h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-sm text-gray-500 hover:text-blue-600">Terms of Service</a></li>
                        <li><a href="#" class="text-sm text-gray-500 hover:text-blue-600">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="mt-12 pt-8 border-t border-gray-200 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-sm text-gray-500">&copy; {{ date('Y') }} Windlight. All rights reserved.</p>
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
