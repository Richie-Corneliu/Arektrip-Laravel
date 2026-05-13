@extends('layouts.public')

@section('content')
<section class="section">
  <div class="container card" style="margin: 2rem auto; padding: 2rem;">
    <div style="margin-bottom: 1.5rem;">
        <a href="{{ route('admin.dashboard') }}" class="btn" style="background-color: #64748b; color: white; padding: 0.5rem 1rem; border-radius: 6px; text-decoration: none; font-size: 0.9rem;">
            &larr; Kembali ke Dashboard Admin
        </a>
    </div>
    <h2>Verifikasi Reservasi User</h2>
    
    <div style="overflow-x: auto; margin-top: 1.5rem;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #ddd; text-align: left;">
                    <th style="padding: 1rem;">ID Pesanan</th>
                    <th style="padding: 1rem;">Pelanggan</th>
                    <th style="padding: 1rem;">Destinasi</th>
                    <th style="padding: 1rem;">Total Bayar</th>
                    <th style="padding: 1rem;">Status</th>
                    <th style="padding: 1rem;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reservations as $res)
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 1rem;">#TRX-{{ $res->id }}</td>
                    <td style="padding: 1rem;"><strong>{{ $res->customer_name }}</strong></td>
                    <td style="padding: 1rem;">{{ $res->destination->name }}</td>
                    <td style="padding: 1rem; color: #e11d48; font-weight: bold;">
                        Rp {{ number_format($res->total_price, 0, ',', '.') }}
                    </td>
                    <td style="padding: 1rem;">
                        <span style="padding: 0.3rem 0.6rem; border-radius: 20px; font-size: 0.8rem; 
                            background-color: {{ $res->status == 'Lunas' ? '#dcfce7' : ($res->status == 'Dibatalkan' ? '#fee2e2' : '#fef9c3') }};
                            color: {{ $res->status == 'Lunas' ? '#166534' : ($res->status == 'Dibatalkan' ? '#991b1b' : '#854d0e') }};">
                            {{ $res->status }}
                        </span>
                    </td>
                    <td style="padding: 1rem;">
                        @if($res->status == 'Menunggu Pembayaran')
                        <form action="{{ route('admin.reservations.verify', $res->id) }}" method="POST" style="display:inline;">
                            @csrf @method('PATCH')
                            <button class="btn" style="background-color: #22c55e; color: white; padding: 0.4rem 0.8rem; font-size: 0.8rem;">Konfirmasi Lunas</button>
                        </form>
                        
                        <form action="{{ route('admin.reservations.cancel', $res->id) }}" method="POST" style="display:inline;">
                            @csrf @method('PATCH')
                            <button class="btn" style="background-color: #ef4444; color: white; padding: 0.4rem 0.8rem; font-size: 0.8rem;">Batalkan</button>
                        </form>
                        @else
                        <span style="color: #999; font-style: italic;">Selesai</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
  </div>
</section>
@endsection