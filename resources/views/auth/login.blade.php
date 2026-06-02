<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - ArekTrip</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-gray-50 dark:bg-gray-900 min-h-screen flex items-center justify-center p-4 sm:p-6">

    <div class="w-full max-w-5xl bg-white dark:bg-gray-800 shadow-2xl overflow-hidden rounded-2xl flex flex-col md:flex-row">

        <div class="md:w-1/2 bg-green-700 relative overflow-hidden hidden md:block">
            <img src="{{ asset('Asset/tunjungan.jpg') }}" alt="Surabaya" class="absolute inset-0 w-full h-full object-cover opacity-60 mix-blend-multiply transition-transform duration-700 hover:scale-105">
            <div class="absolute inset-0 bg-gradient-to-t from-green-900/90 via-green-800/40 to-transparent"></div>

            <div class="relative z-10 h-full flex flex-col justify-end p-10 pb-12">
                <h2 class="text-4xl font-bold text-white mb-3 drop-shadow-lg">ArekTrip</h2>
                <p class="text-green-50 text-lg leading-relaxed">
                    Gerbang utamamu untuk menjelajahi sudut terindah dan kelezatan kuliner paling autentik di Surabaya.
                </p>
            </div>
        </div>

        <div class="w-full md:w-1/2 p-8 sm:p-12 flex flex-col justify-center">
            
            <div class="mb-8 text-center md:text-left">
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white">Selamat Datang Kembali 👋</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Silakan masukkan email dan password untuk melanjutkan.</p>
            </div>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <x-input-label for="email" :value="__('Email')" class="font-semibold text-gray-700 dark:text-gray-300" />
                    <x-text-input id="email" class="block mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-green-500 focus:ring-green-500 transition-colors" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@email.com" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password" :value="__('Password')" class="font-semibold text-gray-700 dark:text-gray-300" />
                    <x-text-input id="password" class="block mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-green-500 focus:ring-green-500 transition-colors" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="flex items-center justify-between pt-2">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 dark:border-gray-600 text-green-600 shadow-sm focus:ring-green-500 dark:bg-gray-800" name="remember">
                        <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">Ingat saya</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm font-medium text-green-600 dark:text-green-400 hover:text-green-500 hover:underline transition-colors" href="{{ route('password.request') }}">
                            Lupa password?
                        </a>
                    @endif
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-md text-sm font-bold text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-all duration-300 transform hover:-translate-y-0.5">
                        Log in
                    </button>
                </div>
            </form>

            <div class="mt-8 text-center text-sm text-gray-600 dark:text-gray-400 border-t border-gray-200 dark:border-gray-700 pt-6">
                Belum punya akun ArekTrip?
                <a href="{{ route('register') }}" class="font-bold text-green-600 dark:text-green-400 hover:text-green-500 hover:underline transition-colors ml-1">
                    Daftar sekarang
                </a>
            </div>

        </div>
    </div>
</body>
</html>