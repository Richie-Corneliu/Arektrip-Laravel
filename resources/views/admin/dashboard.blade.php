@extends('layouts.public')

@section('content')
<section class="min-h-screen py-12 bg-gray-50 dark:bg-gray-900 transition-colors duration-300 pt-28">
    <div class="container mx-auto px-4">
        
        <!-- Header Dashboard -->
        <div class="mb-10">
            <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white">
                Selamat Datang, {{ Auth::user()->name }}
            </h2>
            <p class="text-gray-500 dark:text-gray-400 mt-2">
                Kelola data dan reservasi ArekTrip dari sini.
            </p>
        </div>

        <!-- Statistik Ringkas -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            
            <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 text-center">
                <h2 class="text-4xl font-black text-gray-900 dark:text-white">{{ $totalWisata }}</h2>
                <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 mt-2 uppercase tracking-wider">Total Wisata</p>
            </div>

            <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 text-center">
                <h2 class="text-4xl font-black text-gray-900 dark:text-white">{{ $totalReservasi }}</h2>
                <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 mt-2 uppercase tracking-wider">Total Reservasi</p>
            </div>

            <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 text-center">
                <h2 class="text-4xl font-black text-yellow-500">{{ $pending }}</h2>
                <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 mt-2 uppercase tracking-wider">Pending</p>
            </div>

            <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 text-center">
                <h2 class="text-4xl font-black text-green-500">{{ $paid }}</h2>
                <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 mt-2 uppercase tracking-wider">Paid</p>
            </div>

        </div>

        <!-- Menu Utama Admin -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Link Kelola Wisata -->
            <a href="{{ route('admin.destinations.index') }}" class="group block p-8 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 hover:border-green-500 dark:hover:border-green-500 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-xl font-bold text-gray-800 dark:text-white group-hover:text-green-600 dark:group-hover:text-green-400 transition-colors">
                            Kelola Wisata
                        </h4>
                        <p class="text-gray-500 dark:text-gray-400 mt-2 text-sm">
                            Tambah dan atur data wisata ArekTrip
                        </p>
                    </div>
                    <div class="text-gray-300 dark:text-gray-600 group-hover:text-green-500 transition-colors">
                        <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </a>

            <!-- Link Reservasi -->
            <a href="{{ route('admin.reservations.index') }}" class="group block p-8 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 hover:border-green-500 dark:hover:border-green-500 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-xl font-bold text-gray-800 dark:text-white group-hover:text-green-600 dark:group-hover:text-green-400 transition-colors">
                            Reservasi
                        </h4>
                        <p class="text-gray-500 dark:text-gray-400 mt-2 text-sm">
                            Verifikasi pembayaran dan tiket user
                        </p>
                    </div>
                    <div class="text-gray-300 dark:text-gray-600 group-hover:text-green-500 transition-colors">
                        <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                    </div>
                </div>
            </a>

        </div>

    </div>
</section>
@endsection