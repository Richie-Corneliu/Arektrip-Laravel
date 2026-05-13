@extends('layouts.public')

@section('content')
<section class="section">
  <div class="container checkout-grid">

    <div class="checkout-summary card">
      <div class="content">
        <h3>Ringkasan Pesanan</h3>
        <p><strong>{{ $destination->name }}</strong></p>
        
        @if($destination->maps_url)
        <a href="{{ $destination->maps_url }}" target="_blank" class="map-link" style="display: block; margin-bottom: 1rem;">
          Lihat lokasi di Google Maps
        </a>
        @endif

        <p class="checkout-price" style="font-size: 1.25rem; font-weight: bold; color: #e11d48;">
          Rp {{ number_format($destination->price, 0, ',', '.') }} <span style="font-size: 0.9rem; font-weight: normal; color: #666;">/ tiket</span>
        </p>
      </div>
    </div>

    <div class="checkout-form card">
      <div class="content">
        <h3>Data Pemesan</h3>

        <form method="POST" action="{{ route('checkout.store', $destination->id) }}">
          @csrf
          
          @if ($errors->any())
            <div style="background-color: #fef2f2; color: #ef4444; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                <ul style="margin: 0; padding-left: 1.5rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
          @endif

          <label>Nama Lengkap</label>
          <input type="text" name="customer_name" value="{{ old('customer_name') }}" required style="width: 100%; margin-bottom: 1rem; padding: 0.8rem; border-radius: 8px; border: 1px solid #ddd;">

          <label>Rencana Tanggal Kunjungan</label>
          <input type="date" name="visit_date" value="{{ old('visit_date') }}" required style="width: 100%; margin-bottom: 1rem; padding: 0.8rem; border-radius: 8px; border: 1px solid #ddd;">

          <label>Jumlah Tiket / Porsi</label>
          <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" required style="width: 100%; margin-bottom: 1rem; padding: 0.8rem; border-radius: 8px; border: 1px solid #ddd;">

          <label>Catatan Tambahan (Opsional)</label>
          <textarea name="notes" rows="3" placeholder="Contoh: Datang jam 10 pagi..." style="width: 100%; margin-bottom: 1.5rem; padding: 0.8rem; border-radius: 8px; border: 1px solid #ddd;">{{ old('notes') }}</textarea>

          <button type="submit" class="btn primary" style="width: 100%; font-size: 1.1rem; padding: 1rem;">
            Lanjut ke Pembayaran
          </button>
        </form>
      </div>
    </div>

  </div>
</section>
@endsection