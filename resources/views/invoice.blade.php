@extends('layouts.public')

@section('content')
<section class="section">
  <div class="container" style="max-width: 600px; margin: 2rem auto; text-align: center;">
    
    <div style="background: var(--surface); padding: 2rem; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
      
      <div style="background-color: #fef2f2; color: #ef4444; padding: 0.5rem; border-radius: 8px; display: inline-block; font-weight: bold; margin-bottom: 1rem;">
        Status: {{ $reservation->status }}
      </div>

      <h2 style="margin-top: 0;">Selesaikan Pembayaran</h2>
      <p style="color: #666;">Hai, <strong>{{ $reservation->customer_name }}</strong>. Silakan lakukan pembayaran menggunakan QRIS di bawah ini.</p>

      <div style="background: #f9fafb; border: 1px dashed #ccc; padding: 1.5rem; border-radius: 8px; margin: 1.5rem 0;">
        <p style="margin-bottom: 0.5rem; font-size: 0.9rem;">Total yang harus dibayar:</p>
        <h1 style="color: #e11d48; margin: 0;">Rp {{ number_format($reservation->total_price, 0, ',', '.') }}</h1>
        <p style="font-size: 0.9rem; color: #666; margin-top: 0.5rem;">Tiket: {{ $reservation->destination->name }} ({{ $reservation->quantity }}x)</p>
      </div>

      <div style="margin-bottom: 2rem;">
        <img src="{{ asset('Asset/qris-gopay.jpeg') }}" alt="QRIS ArekTrip" style="max-width: 250px; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <p style="font-size: 0.8rem; color: #666; margin-top: 0.5rem;">Scan menggunakan GoPay, OVO, Dana, atau M-Banking</p>
      </div>

      @php
        // UBAH DENGAN NOMOR WA MILIKMU (Gunakan 62, hilangkan angka 0 di depan)
        $waNumber = "6285171136986"; 
        
        // Pesan otomatis yang terformat
        $message = "Halo Admin ArekTrip! Saya ingin konfirmasi pembayaran.%0A%0A*Detail Pesanan:*%0A- Nama: " . $reservation->customer_name . "%0A- Destinasi: " . $reservation->destination->name . "%0A- Tanggal: " . $reservation->visit_date . "%0A- Total: *Rp " . number_format($reservation->total_price, 0, ',', '.') . "*%0A%0ABerikut saya lampirkan bukti transfer pembayarannya.";
        
        $waLink = "https://wa.me/" . $waNumber . "?text=" . $message;
      @endphp

      <p style="margin-bottom: 1rem;">Sudah transfer? Jangan lupa konfirmasi agar tiketmu segera diterbitkan!</p>
      
      <a href="{{ $waLink }}" target="_blank" class="btn" style="background-color: #25D366; color: white; display: block; padding: 1rem; font-size: 1.1rem; border-radius: 8px; text-decoration: none; font-weight: bold;">
        Kirim Bukti Pembayaran via WhatsApp
      </a>

    </div>

  </div>
</section>
@endsection