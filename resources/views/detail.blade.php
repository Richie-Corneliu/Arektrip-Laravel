@extends('layouts.public')

@section('content')
<section class="detail-hero">
  <img src="{{ asset('Asset/' . $destination->cover_image) }}" alt="{{ $destination->name }}">
</section>

<section class="section">
  <div class="container detail-grid">

    <div class="detail-main card">
      <div class="content">
        <h1>{{ $destination->name }}</h1>

        @if($destination->maps_url)
        <a href="{{ $destination->maps_url }}" target="_blank" style="display: inline-flex; align-items: center; gap: 0.4rem; color: #1a73e8; font-weight: bold; text-decoration: underline; margin-bottom: 1rem;">
          📍 Lihat lokasi di Google Maps
        </a>
        @endif

        <div class="detail-deskripsi">
          {!! nl2br(e($destination->description)) !!}
        </div>
      </div>
    </div>

    <aside class="detail-sidebar card">
      <div class="content">
        <h3>Informasi</h3>

        <p>
          <strong>Kategori:</strong><br>
          {{ ucfirst($destination->category) }}
        </p>

        <p>
          <strong>Harga:</strong><br>
          Rp {{ number_format($destination->price, 0, ',', '.') }}
        </p>

        @auth
        <form action="{{ route('wishlist.store', $destination->id) }}" method="POST" style="margin-top: 1rem;">
          @csrf
          <button type="submit" class="btn" style="background-color: #f43f5e; color: white; width: 100%; border: none; padding: 0.8rem; border-radius: 8px; cursor: pointer; font-weight: bold;">
              ❤️ Simpan ke Wishlist
          </button>
        </form>
        @else
        <p style="font-size: 0.9rem; color: #64748b; margin-top: 1rem;">
          <a href="{{ route('login') }}" style="color: #10b981; font-weight: bold;">Login</a> untuk menyimpan ke wishlist.
        </p>
        @endauth
        
        <a href="{{ route('checkout', $destination->id) }}" class="btn primary" style="margin-top:1rem;width:100%;justify-content:center;">
          Reservasi Sekarang
        </a>
      </div>
    </aside>

  </div>
</section>

<hr class="my-12 border-slate-200 dark:border-gray-700">
    
    <div class="card p-8 bg-slate-50 dark:bg-gray-800 rounded-xl mb-8 border border-slate-100 dark:border-gray-700">
        <h3 class="text-xl font-bold mb-6 text-gray-900 dark:text-white">Tulis Ulasan Pengalamanmu</h3>
        
        <form action="{{ route('reviews.store', $destination->id) }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div class="w-full">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Kamu</label>
                    <input type="text" name="customer_name" required 
                           class="w-full p-3 rounded-lg border border-slate-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-green-500">
                </div>
                <div class="w-full">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Beri Penilaian (1-5)</label>
                    <select name="rating" required 
                            class="w-full p-3 rounded-lg border border-slate-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-green-500">
                        <option value="5">⭐⭐⭐⭐⭐ (5) Sangat Puas</option>
                        <option value="4">⭐⭐⭐⭐ (4) Puas</option>
                        <option value="3">⭐⭐⭐ (3) Cukup</option>
                        <option value="2">⭐⭐ (2) Kurang</option>
                        <option value="1">⭐ (1) Sangat Kurang</option>
                    </select>
                </div>
            </div>
            
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Ceritakan Pengalamanmu</label>
            <textarea name="comment" rows="4" required 
                      class="w-full p-3 rounded-lg border border-slate-200 dark:border-gray-700 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-green-500 mb-4"></textarea>
            
            <button type="submit" class="bg-green-600 text-white font-semibold py-3 px-6 rounded-lg hover:bg-green-700 transition-colors duration-200">
                Kirim Ulasan
            </button>
        </form>
    </div>

    <div class="mb-8">
        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Ulasan Pengunjung ({{ $destination->reviews->count() }})</h3>
        
        <div class="space-y-6">
            @forelse($destination->reviews()->latest()->get() as $review)
                <div class="border-b border-slate-100 dark:border-gray-700 pb-6 last:border-b-0">
                    <div class="flex justify-between items-center mb-2">
                        <strong class="font-bold text-gray-900 dark:text-white">{{ $review->customer_name }}</strong>
                        <span class="text-yellow-500 dark:text-yellow-400">{{ str_repeat('⭐', $review->rating) }}</span>
                    </div>
                    <p class="text-slate-600 dark:text-slate-400 text-sm mb-1">{{ $review->comment }}</p>
                    <small class="text-slate-400 dark:text-slate-600 text-xs">{{ $review->created_at->diffForHumans() }}</small>
                </div>
            @empty
                <p class="text-slate-500 dark:text-slate-500 italic text-center py-8">Belum ada ulasan untuk destinasi ini. Jadilah yang pertama!</p>
            @endforelse
        </div>
    </div>
@endsection