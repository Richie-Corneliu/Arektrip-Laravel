@extends('layouts.public')

@section('content')
<section class="min-h-screen py-12 bg-gray-50 dark:bg-gray-900 transition-colors duration-300 pt-28">
    <div class="container mx-auto px-4">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-bold rounded-xl shadow-sm transition-all transform hover:-translate-x-1 mb-3">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali ke Dashboard Admin
                </a>
                <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white">Daftar Wisata & Kuliner</h2>
            </div>
            <a href="{{ route('admin.destinations.create') }}" class="inline-flex items-center justify-center px-5 py-3 bg-green-600 hover:bg-green-700 text-white font-bold rounded-xl shadow-md transition-all transform hover:-translate-y-0.5 whitespace-nowrap">
                ✨ Tambah Data Baru
            </a>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl overflow-hidden border border-gray-100 dark:border-gray-700">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-700/50 border-b border-gray-100 dark:border-gray-700">
                            <th class="p-5 text-sm font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider w-16 text-center">No</th>
                            <th class="p-5 text-sm font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider w-32">Gambar</th>
                            <th class="p-5 text-sm font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Nama Destinasi</th>
                            <th class="p-5 text-sm font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider w-32">Kategori</th>
                            <th class="p-5 text-sm font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider w-40">Harga</th>
                            <th class="p-5 text-sm font-bold text-gray-600 dark:text-gray-300 uppercase tracking-wider w-44 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($destinations as $index => $item)
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="p-5 text-center text-gray-600 dark:text-gray-400 font-medium">{{ $index + 1 }}</td>
                            <td class="p-5">
                                <img src="{{ asset('Asset/' . $item->cover_image) }}" alt="{{ $item->name }}" class="w-20 h-14 object-cover rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                            </td>
                            <td class="p-5">
                                <span class="text-gray-900 dark:text-white font-bold block text-base leading-tight">{{ $item->name }}</span>
                                <span class="text-sm text-gray-500 dark:text-gray-400 mt-1 block max-w-md">
                                    {{ \Illuminate\Support\Str::limit($item->short_desc, 65) }}
                                </span>
                            </td>
                            <td class="p-5">
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $item->category == 'wisata' ? 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400' : 'bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-400' }}">
                                    {{ $item->category }}
                                </span>
                            </td>
                            <td class="p-5">
                                <span class="text-gray-900 dark:text-gray-100 font-extrabold">
                                    Rp {{ number_format($item->price, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="p-5 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.destinations.edit', $item->id) }}" class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold rounded-lg transition-all shadow-sm">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.destinations.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah kamu yakin ingin menghapus destinasi ini? Data tidak bisa dikembalikan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 bg-rose-500 hover:bg-rose-600 text-white text-xs font-bold rounded-lg transition-all shadow-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="p-10 text-center text-gray-500 dark:text-gray-400 font-medium italic">
                                Belum ada data destinasi. Silakan tambah data baru.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</section>
@endsection