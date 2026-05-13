@extends('layouts.public')

@section('content')
<section class="section">
  <div class="container">
    <h2>Selamat Datang, {{ Auth::user()->username }}</h2>
    <p class="small" style="margin-bottom: 2rem;">Kelola data dan reservasi ArekTrip dari sini.</p>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        
        <div class="card" style="text-align: center; padding: 1.5rem;">
            <h2 style="font-size: 2.5rem; margin: 0;">{{ $totalWisata }}</h2>
            <p style="color: #64748b; margin-top: 0.5rem; margin-bottom: 0;">Total Wisata</p>
        </div>

        <div class="card" style="text-align: center; padding: 1.5rem;">
            <h2 style="font-size: 2.5rem; margin: 0;">{{ $totalReservasi }}</h2>
            <p style="color: #64748b; margin-top: 0.5rem; margin-bottom: 0;">Total Reservasi</p>
        </div>

        <div class="card" style="text-align: center; padding: 1.5rem;">
            <h2 style="font-size: 2.5rem; margin: 0; color: #eab308;">{{ $pending }}</h2>
            <p style="color: #64748b; margin-top: 0.5rem; margin-bottom: 0;">Pending</p>
        </div>

        <div class="card" style="text-align: center; padding: 1.5rem;">
            <h2 style="font-size: 2.5rem; margin: 0; color: #22c55e;">{{ $paid }}</h2>
            <p style="color: #64748b; margin-top: 0.5rem; margin-bottom: 0;">Paid</p>
        </div>

    </div>

    <div class="admin-menu" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
      
      <a href="{{ route('admin.destinations.index') }}" class="admin-menu-card card" style="text-decoration: none; padding: 1.5rem; display: block;">
        <h4 style="margin-top: 0; color: #1f2937;">Kelola Wisata</h4>
        <p style="margin-bottom: 0; color: #64748b;">Tambah dan atur data wisata</p>
      </a>

      <a href="{{ route('admin.reservations.index') }}" class="admin-menu-card card" style="text-decoration: none; padding: 1.5rem; display: block;">
          <h4 style="margin-top: 0; color: #1f2937;">Reservasi</h4>
          <p style="margin-bottom: 0; color: #64748b;">Verifikasi pembayaran user</p>
      </a>

    </div>

  </div>
</section>
@endsection