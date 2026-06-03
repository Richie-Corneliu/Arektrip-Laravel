@extends('layouts.public')

@section('content')
<section class="min-h-screen py-12 bg-gray-50 dark:bg-gray-900 transition-colors duration-300 pt-28">
    <div class="container mx-auto px-4 flex justify-center">
        
        <div class="w-full max-w-2xl bg-white dark:bg-gray-800 rounded-3xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="h-3 bg-green-500 w-full"></div>
            
            <div class="p-8 sm:p-10">
                <div class="flex items-center gap-4 mb-6">
                    <a href="{{ route('admin.destinations.index') }}" class="text-gray-400 hover:text-gray-600 dark:hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    </a>
                    <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white">Tambah Wisata & Kuliner</h2>
                </div>

                <form method="POST" action="{{ route('admin.destinations.store') }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Nama Destinasi</label>
                        <input type="text" name="name" required placeholder="Contoh: Ekowisata Mangrove" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition-colors">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Deskripsi Singkat (Tampil di Card)</label>
                        <textarea name="short_desc" rows="2" required placeholder="Tulis ringkasan singkat destinasi..." class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition-colors resize-none"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Deskripsi Lengkap</label>
                        <textarea name="description" rows="4" required placeholder="Tulis cerita lengkap mengenai daya tarik, sejarah, atau rincian kuliner di sini..." class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition-colors resize-none"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Link Google Maps</label>
                        <input type="text" name="maps_url" required placeholder="https://maps.google.com/..." class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition-colors">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Kategori</label>
                        <select name="category" required class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition-colors cursor-pointer font-medium">
                            <option value="wisata">🏖️ Wisata</option>
                            <option value="kuliner">🍜 Kuliner</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Harga (Rp)</label>
                        <input type="number" name="price" required placeholder="0" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition-colors">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">Gambar Utama (Cover)</label>
                        <input type="file" name="cover_image" accept="image/*" required class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-900 text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-1.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-green-100 file:text-green-700 dark:file:bg-green-900/40 dark:file:text-green-400 hover:file:bg-green-200 cursor-pointer">
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full py-4 px-6 rounded-xl text-white font-bold text-lg bg-green-600 hover:bg-green-700 focus:ring-4 focus:ring-green-500/50 transition-all duration-300 shadow-md transform hover:-translate-y-0.5">
                            💾 Simpan Destinasi
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</section>
@endsection