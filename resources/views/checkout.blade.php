@extends('layouts.public')

@section('content')
<section class="min-h-screen py-12 px-4 bg-gray-50 dark:bg-gray-900 transition-colors duration-300 flex items-start justify-center pt-28">
    
    <div class="w-full max-w-5xl mx-auto flex flex-col md:flex-row gap-8 items-start justify-center">

        <div class="w-full md:w-5/12 bg-white dark:bg-gray-800 rounded-3xl shadow-xl border border-gray-100 dark:border-gray-700 relative overflow-hidden flex-shrink-0">
            <div class="h-4 bg-green-500 w-full"></div>
            
            <div class="p-8 text-center">
                <h3 class="text-2xl font-extrabold text-gray-900 dark:text-white mb-6">Ringkasan Pesanan</h3>
                
                <div class="bg-gray-50 dark:bg-gray-700/50 rounded-2xl p-6 border border-gray-100 dark:border-gray-600">
                    <h4 class="text-xl font-bold text-gray-800 dark:text-gray-100 mb-3">{{ $destination->name }}</h4>

                    @if($destination->maps_url)
                    <a href="{{ $destination->maps_url }}" target="_blank" class="inline-flex items-center justify-center text-sm font-semibold text-green-600 dark:text-green-400 hover:text-green-700 hover:underline transition-colors mb-6">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        Lihat lokasi di Google Maps
                    </a>
                    @endif

                    <div class="w-full h-px bg-gray-200 dark:bg-gray-600 mb-6"></div>

                    <div>
                        <h2 class="text-4xl font-black text-rose-600 dark:text-rose-400 mb-1">
                            Rp {{ number_format($destination->price, 0, ',', '.') }}
                        </h2>
                        <p class="text-sm font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest">HARGA / tiket</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="w-full md:w-7/12 bg-white dark:bg-gray-800 rounded-3xl shadow-xl border border-gray-100 dark:border-gray-700 p-8 sm:p-10">
            <h3 class="text-2xl font-extrabold text-gray-900 dark:text-white mb-6">Data Pemesan</h3>

            <form method="POST" action="{{ route('checkout.store', $destination->id) }}" class="space-y-5">
                @csrf
                
                @if ($errors->any())
                    <div class="bg-red-50 dark:bg-red-900/30 text-red-600 dark:text-red-400 p-4 rounded-xl border border-red-200 dark:border-red-800 mb-4">
                        <ul class="list-disc list-inside text-sm font-medium">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Nama Lengkap</label>
                    <input type="text" name="customer_name" value="{{ old('customer_name') }}" required placeholder="Ketik nama pemesan" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition-colors">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Rencana Tanggal Kunjungan</label>
                    <input type="date" name="visit_date" value="{{ old('visit_date') }}" required class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition-colors">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Jumlah Tiket / Porsi</label>
                    <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" required class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition-colors">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Catatan Tambahan (Opsional)</label>
                    <textarea name="notes" rows="3" placeholder="Contoh: Datang sekitar jam 10 pagi..." class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition-colors resize-none">{{ old('notes') }}</textarea>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-4 px-6 rounded-xl text-white font-bold text-lg bg-green-600 hover:bg-green-700 focus:ring-4 focus:ring-green-500/50 transition-all duration-300 shadow-lg transform hover:-translate-y-0.5">
                        Lanjut ke Pembayaran
                    </button>
                </div>
            </form>
        </div>

    </div>
</section>
@endsection