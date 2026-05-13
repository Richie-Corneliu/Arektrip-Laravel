@extends('layouts.public')

@section('content')
<section class="section">
  <div class="container card" style="margin: 2rem auto; padding: 2rem;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h2>Daftar Wisata & Kuliner</h2>
        <a href="{{ route('admin.destinations.create') }}" class="btn primary">Tambah Data Baru</a>
    </div>

    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 2px solid #ddd;">
                    <th style="padding: 1rem;">No</th>
                    <th style="padding: 1rem;">Gambar</th>
                    <th style="padding: 1rem;">Nama Destinasi</th>
                    <th style="padding: 1rem;">Kategori</th>
                    <th style="padding: 1rem;">Harga</th>
                    <th style="padding: 1rem;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($destinations as $index => $item)
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 1rem;">{{ $index + 1 }}</td>
                    <td style="padding: 1rem;">
                        <img src="{{ asset('Asset/' . $item->cover_image) }}" alt="{{ $item->name }}" style="width: 80px; height: 50px; object-fit: cover; border-radius: 8px;">
                    </td>
                    <td style="padding: 1rem;">
                        <strong>{{ $item->name }}</strong><br>
                        <small style="color: #666;">{{ \Illuminate\Support\Str::limit($item->short_desc, 50) }}</small>
                    </td>
                    <td style="padding: 1rem; text-transform: capitalize;">{{ $item->category }}</td>
                    <td style="padding: 1rem;">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td style="padding: 1rem;">
                        <a href="{{ route('admin.destinations.edit', $item->id) }}" class="btn" style="background-color: #f59e0b; color: white; padding: 0.4rem 0.8rem; font-size: 0.8rem; margin-right: 0.5rem;">Edit</a>
                        
                        <form action="{{ route('admin.destinations.destroy', $item->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Apakah kamu yakin ingin menghapus destinasi ini? Data tidak bisa dikembalikan.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn" style="background-color: #ef4444; color: white; padding: 0.4rem 0.8rem; font-size: 0.8rem;">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="padding: 2rem; text-align: center; color: #666;">
                        Belum ada data destinasi. Silakan tambah data baru.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

  </div>
</section>
@endsection