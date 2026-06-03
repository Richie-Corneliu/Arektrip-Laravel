@extends('layouts.public')

@section('content')
<section class="min-h-screen py-12 bg-gray-50 dark:bg-gray-900 transition-colors duration-300 pt-28">
    <div class="container mx-auto px-4">
        
        <!-- Tombol Kembali & Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-bold rounded-xl shadow-sm transition-all transform hover:-translate-x-1 mb-4">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali ke Dashboard Admin
                </a>
                <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white">Verifikasi Reservasi User</h2>
            </div>
        </div>

        <!-- Tabel Card -->
        <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl overflow-hidden border border-gray-100 dark:border-gray-700">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-700/50 border-bottom border-gray-100 dark:border-gray-700">
                            <th class="p-5 text-sm font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider">ID Pesanan</th>
                            <th class="p-5 text-sm font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Pelanggan</th>
                            <th class="p-5 text-sm font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Destinasi</th>
                            <th class="p-5 text-sm font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Total Bayar</th>
                            <th class="p-5 text-sm font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Status</th>
                            <th class="p-5 text-sm font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach($reservations as $res)
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="p-5 text-gray-600 dark:text-gray-400 font-medium">#TRX-{{ $res->id }}</td>
                            <td class="p-5">
                                <span class="text-gray-900 dark:text-white font-bold">{{ $res->customer_name }}</span>
                            </td>
                            <td class="p-5 text-gray-700 dark:text-gray-300">{{ $res->destination->name }}</td>
                            <td class="p-5">
                                <span class="text-rose-600 dark:text-rose-400 font-black text-lg">
                                    Rp {{ number_format($res->total_price, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="p-5">
                                @php
                                    $statusClasses = [
                                        'Lunas' => 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400',
                                        'Dibatalkan' => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
                                        'Menunggu Pembayaran' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400'
                                    ];
                                    $class = $statusClasses[$res->status] ?? 'bg-gray-100 text-gray-700';
                                @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-tighter {{ $class }}">
                                    {{ $res->status }}
                                </span>
                            </td>
                            <td class="p-5 space-x-2">
                                @if($res->status == 'Menunggu Pembayaran')
                                <div class="flex gap-2">
                                    <form action="{{ route('admin.reservations.verify', $res->id) }}" method="POST" class="inline">
                                        @csrf @method('PATCH')
                                        <button class="px-3 py-1.5 bg-green-500 hover:bg-green-600 text-white text-xs font-bold rounded-lg transition-all shadow-sm">
                                            Konfirmasi Lunas
                                        </button>
                                    </form>
                                    
                                    <form action="{{ route('admin.reservations.cancel', $res->id) }}" method="POST" class="inline">
                                        @csrf @method('PATCH')
                                        <button class="px-3 py-1.5 bg-red-500 hover:bg-red-600 text-white text-xs font-bold rounded-lg transition-all shadow-sm">
                                            Batalkan
                                        </button>
                                    </form>
                                </div>
                                @else
                                <span class="text-gray-400 dark:text-gray-600 italic text-sm">Selesai</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection