@extends('layouts.public')

@section('content')
<section class="w-full min-h-screen py-12 px-4 flex flex-col items-center justify-center bg-gray-50 dark:bg-gray-900 transition-colors duration-300 pt-28">
    
    <div class="w-full max-w-lg mx-auto bg-white dark:bg-gray-800 rounded-3xl shadow-2xl overflow-hidden border border-gray-100 dark:border-gray-700">
        
        <!-- Aksen Hijau ArekTrip -->
        <div class="h-3 bg-green-500 w-full"></div>

        <div class="p-8 sm:p-10 flex flex-col items-center">
            
            <!-- Status Badge Dinamis -->
            <div class="inline-flex items-center justify-center px-4 py-1.5 mb-6 rounded-full text-sm font-bold 
                {{ $reservation->status == 'Lunas' ? 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-400 border-green-200' : 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/50 dark:text-yellow-400 border-yellow-200' }} border">
                <svg class="mr-2 flex-shrink-0" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Status: {{ ucfirst($reservation->status) }}
            </div>

            <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white mb-2 text-center">
                {{ $reservation->status == 'Lunas' ? 'Pembayaran Berhasil!' : 'Selesaikan Pembayaran' }}
            </h2>
            <p class="text-gray-600 dark:text-gray-400 text-center">
                Hai, <span class="font-bold text-gray-900 dark:text-white">{{ $reservation->customer_name }}</span>. 
                {{ $reservation->status == 'Lunas' ? 'Tiketmu sudah aktif dan siap digunakan.' : 'Silakan lakukan pembayaran untuk menerbitkan tiketmu.' }}
            </p>

            <!-- Tiket Digital Visual -->
            <div class="w-full bg-gray-50 dark:bg-gray-900/50 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-2xl p-6 my-8 relative">
                <!-- Efek Sobekan Tiket -->
                <div class="absolute -left-4 top-1/2 w-8 h-8 bg-gray-50 dark:bg-gray-900 rounded-full transform -translate-y-1/2 border-r-2 border-gray-300 dark:border-gray-600"></div>
                <div class="absolute -right-4 top-1/2 w-8 h-8 bg-gray-50 dark:bg-gray-900 rounded-full transform -translate-y-1/2 border-l-2 border-gray-300 dark:border-gray-600"></div>

                <p class="text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-2 text-center">ID PESANAN: #TRX-{{ $reservation->id }}</p>
                <h1 class="text-3xl sm:text-4xl font-black text-rose-600 dark:text-rose-400 mb-3 text-center">Rp {{ number_format($reservation->total_price, 0, ',', '.') }}</h1>
                
                <div class="w-full h-px bg-gray-200 dark:bg-gray-700 my-4"></div>
                
                <div class="flex justify-between items-center text-sm sm:text-base">
                    <span class="text-gray-600 dark:text-gray-400 font-bold pr-4">{{ $reservation->destination->name }}</span>
                    <span class="font-black text-gray-900 dark:text-gray-100 bg-gray-200 dark:bg-gray-700 px-3 py-1 rounded-lg whitespace-nowrap">{{ $reservation->quantity }}x Tiket</span>
                </div>
            </div>

            @if($reservation->status != 'Lunas')
            <!-- Bagian Instruksi Pembayaran -->
            <div class="mb-8 w-full flex flex-col items-center">
                <div class="p-4 bg-white border-2 border-gray-200 dark:border-gray-700 rounded-3xl shadow-md mb-3 w-full max-w-[280px] mx-auto transition-transform hover:scale-105 duration-300">
                    <img src="{{ asset('Asset/qris-gopay.jpeg') }}" alt="QRIS ArekTrip" class="w-full h-auto rounded-2xl mx-auto object-contain">
                </div>
                <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 text-center max-w-xs mt-2">
                    Scan QRIS di atas untuk membayar melalui aplikasi favoritmu (GoPay, OVO, Dana, atau M-Banking).
                </p>
            </div>

            @php
                $waNumber = "6285171136986"; 
                $message = "Halo Admin ArekTrip! Saya ingin konfirmasi pembayaran.%0A%0A*ID Pesanan:* #TRX-" . $reservation->id . "%0A- Nama: " . $reservation->customer_name . "%0A- Destinasi: " . $reservation->destination->name . "%0A- Total: *Rp " . number_format($reservation->total_price, 0, ',', '.') . "*%0A%0ABerikut bukti transfernya.";
                $waLink = "https://wa.me/" . $waNumber . "?text=" . $message;
            @endphp

            <div class="space-y-4 w-full">
                <a href="{{ $waLink }}" target="_blank" class="w-full flex items-center justify-center py-4 px-6 rounded-xl text-white font-bold text-lg bg-[#25D366] hover:bg-[#20bd5a] transition-all duration-300 shadow-lg transform hover:-translate-y-1">
                    <svg class="mr-3 w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    Konfirmasi Via WhatsApp
                </a>
            </div>
            @endif

            <!-- Link Navigasi Kembali -->
            <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-700 w-full text-center">
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">Ingin melihat tiket lainnya?</p>
                <a href="{{ route('reservasi.riwayat') }}" class="text-green-600 dark:text-green-400 font-bold hover:underline">
                    Lihat Riwayat Reservasi Saya
                </a>
            </div>

        </div>
    </div>
</section>
@endsection