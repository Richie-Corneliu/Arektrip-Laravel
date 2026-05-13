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

<hr style="margin: 3rem 0; border: 1px solid #eee;">
    
    <div class="card" style="padding: 2rem; background: #f8fafc; border-radius: 12px; margin-bottom: 2rem;">
        <h3>Tulis Ulasan Pengalamanmu</h3>
        <form action="{{ route('reviews.store', $destination->id) }}" method="POST">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <label>Nama Kamu</label>
                    <input type="text" name="customer_name" required style="width: 100%; padding: 0.8rem; border-radius: 8px; border: 1px solid #ddd;">
                </div>
                <div>
                    <label>Beri Penilaian (1-5)</label>
                    <select name="rating" required style="width: 100%; padding: 0.8rem; border-radius: 8px; border: 1px solid #ddd; background: white;">
                        <option value="5">⭐⭐⭐⭐⭐ (5) Sangat Puas</option>
                        <option value="4">⭐⭐⭐⭐ (4) Puas</option>
                        <option value="3">⭐⭐⭐ (3) Cukup</option>
                        <option value="2">⭐⭐ (2) Kurang</option>
                        <option value="1">⭐ (1) Sangat Kurang</option>
                    </select>
                </div>
            </div>
            <label>Ceritakan Pengalamanmu</label>
            <textarea name="comment" rows="4" required style="width: 100%; padding: 0.8rem; border-radius: 8px; border: 1px solid #ddd; margin-bottom: 1rem;"></textarea>
            
            <button type="submit" class="btn primary">Kirim Ulasan</button>
        </form>
    </div>

    <div>
        <h3>Ulasan Pengunjung ({{ $destination->reviews->count() }})</h3>
        @forelse($destination->reviews()->latest()->get() as $review)
            <div style="border-bottom: 1px solid #eee; padding: 1rem 0;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                    <strong>{{ $review->customer_name }}</strong>
                    <span style="color: #eab308;">{{ str_repeat('⭐', $review->rating) }}</span>
                </div>
                <p style="color: #64748b; margin: 0; font-size: 0.95rem;">{{ $review->comment }}</p>
                <small style="color: #94a3b8;">{{ $review->created_at->diffForHumans() }}</small>
            </div>
        @empty
            <p style="color: #64748b; font-style: italic;">Belum ada ulasan untuk destinasi ini. Jadilah yang pertama!</p>
        @endforelse
    </div>
@endsection