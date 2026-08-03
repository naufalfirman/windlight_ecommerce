<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - {{ config('app.name', 'Windlight') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .bg-pattern {
            background-color: #eff6ff;
            background-image: radial-gradient(#bfdbfe 1px, transparent 1px);
            background-size: 24px 24px;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .animate-float { animation: float 3s ease-in-out infinite; }
    </style>
</head>
<body class="antialiased min-h-screen bg-pattern flex items-center justify-center p-4">

    <div class="w-full max-w-5xl mx-auto">

        {{-- Back to store link --}}
        <div class="text-center mb-6">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-sm text-blue-600 font-medium hover:text-blue-700 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Toko
            </a>
        </div>

        <div class="bg-white rounded-3xl shadow-xl overflow-hidden flex flex-col lg:flex-row">

            {{-- Left Panel: Branding --}}
            <div class="lg:w-5/12 bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 p-10 lg:p-14 flex flex-col justify-between text-white relative overflow-hidden">
                {{-- Decorative circles --}}
                <div class="absolute -top-16 -right-16 w-64 h-64 bg-white/10 rounded-full"></div>
                <div class="absolute -bottom-20 -left-10 w-72 h-72 bg-white/5 rounded-full"></div>
                <div class="absolute top-1/2 right-8 w-32 h-32 bg-blue-400/20 rounded-full blur-xl"></div>

                <div class="relative z-10">
                    <a href="{{ url('/') }}" class="flex items-center gap-3 mb-10">
                        <div class="w-11 h-11 bg-white rounded-2xl flex items-center justify-center shadow-md">
                            <img src="{{ asset('images/logo.jpg') }}" alt="Logo" class="w-9 h-9 rounded-xl object-cover" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                            <div class="w-9 h-9 bg-blue-600 rounded-xl items-center justify-center hidden">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L2 22h20L12 2zm0 4.5l6.5 13h-13L12 6.5z"/></svg>
                            </div>
                        </div>
                        <span class="text-2xl font-bold tracking-tight">{{ config('app.name', 'Windlight') }}</span>
                    </a>

                    {{-- Floating cart illustration --}}
                    <div class="my-8 flex justify-center animate-float">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-36 h-36 text-white/80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>

                    <h2 class="text-3xl font-bold leading-tight mb-3">Halo, Selamat<br>Datang Kembali!</h2>
                    <p class="text-blue-100 text-sm leading-relaxed">Masuk untuk melihat pesanan, melacak pengiriman, dan menikmati pengalaman belanja yang lebih personal.</p>
                </div>

                {{-- Trust badges --}}
                <div class="relative z-10 mt-10 grid grid-cols-3 gap-3">
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-3 text-center">
                        <div class="text-2xl mb-1">🔒</div>
                        <p class="text-[10px] text-blue-100 font-medium leading-tight">Transaksi<br>Aman</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-3 text-center">
                        <div class="text-2xl mb-1">🚚</div>
                        <p class="text-[10px] text-blue-100 font-medium leading-tight">Pengiriman<br>Cepat</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-3 text-center">
                        <div class="text-2xl mb-1">⭐</div>
                        <p class="text-[10px] text-blue-100 font-medium leading-tight">Kualitas<br>Terjamin</p>
                    </div>
                </div>
            </div>

            {{-- Right Panel: Form --}}
            <div class="lg:w-7/12 p-10 lg:p-14 flex flex-col justify-center">

                <div class="max-w-sm mx-auto w-full">
                    <h1 class="text-2xl font-bold text-gray-900 mb-2">Masuk ke Akun</h1>
                    <p class="text-gray-500 text-sm mb-8">Belum punya akun? 
                        <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:underline">Daftar sekarang</a>
                    </p>

                    {{-- Session Status --}}
                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    @if($errors->any())
                        <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-xl">
                            <p class="text-sm text-red-600 font-medium">{{ $errors->first() }}</p>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf

                        {{-- Email --}}
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Alamat Email</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                    placeholder="contoh@email.com"
                                    class="pl-10 block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:bg-white transition-all @error('email') border-red-400 bg-red-50 @enderror">
                            </div>
                        </div>

                        {{-- Password --}}
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="text-xs font-medium text-blue-600 hover:text-blue-700 hover:underline">Lupa Password?</a>
                                @endif
                            </div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                </div>
                                <input id="password" type="password" name="password" required autocomplete="current-password"
                                    placeholder="••••••••"
                                    class="pl-10 block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:bg-white transition-all @error('password') border-red-400 bg-red-50 @enderror">
                            </div>
                        </div>

                        {{-- Remember me --}}
                        <div class="flex items-center">
                            <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 cursor-pointer">
                            <label for="remember_me" class="ml-2 text-sm text-gray-600 cursor-pointer select-none">Ingat saya di perangkat ini</label>
                        </div>

                        {{-- Submit --}}
                        <button type="submit" class="w-full flex items-center justify-center gap-2 py-3.5 px-4 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm hover:shadow-md transition-all active:scale-[0.98]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                            Masuk
                        </button>

                        {{-- Divider --}}
                        <div class="relative flex items-center gap-3 my-2">
                            <div class="flex-1 h-px bg-gray-100"></div>
                            <span class="text-xs text-gray-400">atau</span>
                            <div class="flex-1 h-px bg-gray-100"></div>
                        </div>

                        {{-- Guest tracking --}}
                        <a href="{{ route('track.index') }}" class="w-full flex items-center justify-center gap-2 py-3 px-4 bg-gray-50 hover:bg-gray-100 border border-gray-200 text-gray-700 text-sm font-medium rounded-xl transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l2 2h2m2 0h6"/></svg>
                            Lacak Pesanan Tanpa Login
                        </a>
                    </form>

                    <p class="text-center text-xs text-gray-400 mt-8">
                        &copy; {{ date('Y') }} {{ config('app.name', 'Windlight') }}. Semua hak dilindungi.
                    </p>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
