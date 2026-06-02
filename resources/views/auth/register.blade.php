<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - ArekTrip</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-gray-50 dark:bg-gray-900 min-h-screen flex items-center justify-center p-4 sm:p-6">

    <div class="w-full max-w-5xl bg-white dark:bg-gray-800 shadow-2xl overflow-hidden rounded-2xl flex flex-col md:flex-row-reverse">

        <div class="md:w-1/2 bg-green-700 relative overflow-hidden hidden md:block">
            <img src="{{ asset('Asset/mangrove.jpeg') }}" alt="Petualangan Surabaya" class="absolute inset-0 w-full h-full object-cover opacity-60 mix-blend-multiply transition-transform duration-700 hover:scale-105">
            <div class="absolute inset-0 bg-gradient-to-t from-green-900/90 via-green-800/40 to-transparent"></div>

            <div class="relative z-10 h-full flex flex-col justify-end p-10 pb-12">
                <h2 class="text-4xl font-bold text-white mb-3 drop-shadow-lg">Mulai Petualanganmu</h2>
                <p class="text-green-50 text-lg leading-relaxed">
                    Bergabunglah dengan komunitas ArekTrip dan buat daftar destinasi impianmu di Surabaya sekarang juga.
                </p>
            </div>
        </div>

        <div class="w-full md:w-1/2 p-8 sm:p-12 flex flex-col justify-center">
            
            <div class="mb-8 text-center md:text-left">
                <h3 class="text-2xl font-bold text-gray-800 dark:text-white">Buat Akun Baru ✨</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Daftarkan dirimu untuk mulai menyimpan wishlist dan memberikan ulasan.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <x-input-label for="name" :value="__('Nama Lengkap')" class="font-semibold text-gray-700 dark:text-gray-300" />
                    <x-text-input id="name" class="block mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-green-500 focus:ring-green-500 transition-colors" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Ketik nama lengkapmu" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="email" :value="__('Email')" class="font-semibold text-gray-700 dark:text-gray-300" />
                    <x-text-input id="email" class="block mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-green-500 focus:ring-green-500 transition-colors" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="nama@email.com" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password" :value="__('Password')" class="font-semibold text-gray-700 dark:text-gray-300" />
                    <x-text-input id="password" class="block mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-green-500 focus:ring-green-500 transition-colors" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" class="font-semibold text-gray-700 dark:text-gray-300" />
                    <x-text-input id="password_confirmation" class="block mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-green-500 focus:ring-green-500 transition-colors" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-md text-sm font-bold text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-all duration-300 transform hover:-translate-y-0.5">
                        Daftar Sekarang
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center text-sm text-gray-600 dark:text-gray-400 border-t border-gray-200 dark:border-gray-700 pt-6">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-green-600 dark:text-green-400 hover:text-green-500 hover:underline transition-colors ml-1">
                    Log in di sini
                </a>
            </div>

        </div>
    </div>
</body>
</html>