@extends('layouts.public')

@section('content')
<section class="min-h-screen py-12 bg-gray-50 dark:bg-gray-900 transition-colors duration-300 pt-28">
    <div class="container mx-auto px-4 max-w-5xl">
        
        <div class="mb-10 text-center md:text-left">
            <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white">Riwayat Reservasi Saya</h2>
            <p class="text-gray-500 dark:text-gray-400 mt-2">Pantau status pembayaran dan tiket kunjunganmu di Surabaya.</p>
        </div>

        <div class="space-y-6">
            @forelse($reservations as $res)
                <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl overflow-hidden border border-gray-100 dark:border-gray-700 flex flex-col md:flex-row items-center p-6 md:p-8 gap-6 hover:shadow-2xl transition-shadow duration-300">
                    
                    <div class="w-full md:w-48 h-32 flex-shrink-0">
                        <img src="{{ asset('Asset/' . $res->destination->cover_image) }}" alt="{{ $res->destination->name }}" class="w-full h-full object-cover rounded-2xl shadow-sm">
                    </div>

                    <div class="flex-1 text-center md:text-left">
                        <div class="flex flex-col md:flex-row md:items-center gap-2 mb-2 justify-center md:justify-start">
                            <span class="text-xs font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest">#TRX-{{ $res->id }}</span>
                            @php
                                $statusClasses = [
                                    'Lunas' => 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400 border-green-200',
                                    'Dibatalkan' => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400 border-red-200',
                                    'Menunggu Pembayaran' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400 border-yellow-200'
                                ];
                                $class = $statusClasses[$res->status] ?? 'bg-gray-100 text-gray-700';
                            @endphp
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-tighter {{ $class }} border mx-auto md:mx-0">
                                {{ $res->status }}
                            </span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-1">{{ $res->destination->name }}</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Dipesan pada: {{ $res->created_at->format('d M Y, H:i') }} WIB</p>
                    </div>

                    <div class="text-center md:text-right w-full md:w-auto">
                        <p class="text-xs text-gray-400 uppercase font-bold mb-1">Total Pembayaran</p>
                        <h4 class="text-2xl font-black text-rose-600 dark:text-rose-400 mb-4">Rp {{ number_format($res->total_price, 0, ',', '.') }}</h4>
                        
                        <a href="{{ route('invoice', $res->id) }}" class="inline-flex items-center justify-center px-6 py-2.5 bg-green-600 hover:bg-green-700 text-white text-sm font-bold rounded-xl transition-all shadow-md transform hover:-translate-y-1 w-full md:w-auto">
                            Lihat Detail Tiket
                        </a>
                    </div>
                </div>
            @empty
                <div class="bg-white dark:bg-gray-800 rounded-3xl p-12 text-center border-2 border-dashed border-gray-200 dark:border-gray-700">
                    <div class="w-20 h-20 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 118 0m-4 8v2a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm5 2l12 12m-2 0l-5-5m5 5l-5-5"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Belum Ada Reservasi</h3>
                    <p class="text-gray-500 dark:text-gray-400 mt-2 mb-6">Sepertinya kamu belum merencanakan perjalanan apa pun.</p>
                    <a href="{{ url('/') }}#wisata" class="inline-block px-8 py-3 bg-green-600 text-white font-bold rounded-xl shadow-lg">Cari Destinasi Sekarang</a>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection