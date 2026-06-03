<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard ArekTrip') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Welcome Section dengan Badge Administrator -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl border-l-4 border-green-500 transition-colors duration-300">
                <div class="p-6 md:p-8 text-gray-900 dark:text-gray-100 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-3 mb-2">
                            <h3 class="text-2xl font-bold">Selamat datang, {{ Auth::user()->name }}! 👋</h3>
                            
                            <!-- Badge Khusus Admin -->
                            @if(Auth::user()->role === 'admin' || Auth::user()->is_admin)
                                <span class="px-3 py-1 bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-400 text-xs font-black uppercase tracking-widest rounded-full border border-amber-200 dark:border-amber-700">
                                    ⭐ Administrator
                                </span>
                            @endif
                        </div>
                        <p class="text-gray-500 dark:text-gray-400">
                            @if(Auth::user()->role === 'admin' || Auth::user()->is_admin)
                                Panel kendali pusat untuk memantau destinasi dan reservasi ArekTrip Surabaya.
                            @else
                                Siap untuk menjelajahi keindahan wisata dan kelezatan kuliner Surabaya hari ini?
                            @endif
                        </p>
                    </div>
                    <a href="{{ url('/') }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 transition ease-in-out duration-150 whitespace-nowrap">
                        Mulai Eksplorasi
                    </a>
                </div>
            </div>

            <!-- Grid Menu Dinamis -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                @if(Auth::user()->role === 'admin' || Auth::user()->is_admin)
                    <!-- TAMPILAN ADMIN: Panel Utama -->
                    <a href="{{ route('admin.dashboard') }}" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl p-6 border border-gray-100 dark:border-gray-700 hover:shadow-lg hover:border-green-300 dark:hover:border-green-700 transition-all duration-300 group block border-l-4 border-l-green-500">
                        <div class="w-12 h-12 bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                            <svg class="flex-shrink-0" width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-2 group-hover:text-green-600 dark:group-hover:text-green-400 transition-colors">Panel Utama Admin</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Lihat statistik total wisata, reservasi masuk, dan status pembayaran.</p>
                    </a>

                    <!-- TAMPILAN ADMIN: Kelola Destinasi -->
                    <a href="{{ route('admin.destinations.index') }}" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl p-6 border border-gray-100 dark:border-gray-700 hover:shadow-lg hover:border-amber-300 dark:hover:border-amber-700 transition-all duration-300 group block border-l-4 border-l-amber-500">
                        <div class="w-12 h-12 bg-amber-100 dark:bg-amber-900/40 text-amber-600 dark:text-amber-400 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                            <svg class="flex-shrink-0" width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-2 group-hover:text-amber-600 dark:group-hover:text-amber-400 transition-colors">Kelola Destinasi</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Tambah wisata baru, edit rincian kuliner, atau hapus data lama.</p>
                    </a>

                    <!-- TAMPILAN ADMIN: Verifikasi Pembayaran -->
                    <a href="{{ route('admin.reservations.index') }}" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl p-6 border border-gray-100 dark:border-gray-700 hover:shadow-lg hover:border-blue-300 dark:hover:border-blue-700 transition-all duration-300 group block border-l-4 border-l-blue-500">
                        <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                            <svg class="flex-shrink-0" width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-2 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">Verifikasi Reservasi</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Konfirmasi bukti transfer user dan aktifkan tiket kunjungan.</p>
                    </a>
                @else
                    <!-- TAMPILAN USER: Sama seperti kode sebelumnya (image_d6919b.png) -->
                    <a href="{{ url('/') }}" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl p-6 border border-gray-100 dark:border-gray-700 hover:shadow-lg hover:border-green-300 dark:hover:border-green-700 transition-all duration-300 group block">
                        <div class="w-12 h-12 bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                            <svg class="flex-shrink-0" width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-2 group-hover:text-green-600 dark:group-hover:text-green-400 transition-colors">Jelajah Peta</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Kembali ke beranda untuk mencari destinasi wisata dan tempat makan.</p>
                    </a>

                    <a href="{{ route('wishlist.index') }}" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl p-6 border border-gray-100 dark:border-gray-700 hover:shadow-lg hover:border-rose-300 dark:hover:border-rose-700 transition-all duration-300 group block">
                        <div class="w-12 h-12 bg-rose-100 dark:bg-rose-900/40 text-rose-600 dark:text-rose-400 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                            <svg class="flex-shrink-0" width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-2 group-hover:text-rose-600 dark:group-hover:text-rose-400 transition-colors">Wishlist Saya</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Lihat kembali daftar tempat-tempat yang sudah kamu tandai favorit.</p>
                    </a>

                    <a href="{{ route('profile.edit') }}" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl p-6 border border-gray-100 dark:border-gray-700 hover:shadow-lg hover:border-blue-300 dark:hover:border-blue-700 transition-all duration-300 group block">
                        <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                            <svg class="flex-shrink-0" width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-2 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">Pengaturan Profil</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Kelola informasi akun, alamat email, dan ubah kata sandimu di sini.</p>
                    </a>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>