@extends('layouts.public')

@section('content')
<section class="section">
    <div class="container">
        <h2 style="margin-bottom: 2rem;">Koleksi Favorit Saya</h2>

        @if($wishlists->isEmpty())
            <div class="card" style="text-align: center; padding: 3rem;">
                <p style="color: #64748b;">Kamu belum menyimpan destinasi impian. Ayo jelajahi Surabaya!</p>
                <a href="{{ url('/') }}" class="btn primary">Cari Destinasi</a>
            </div>
        @else
            <div class="grid">
                @foreach($wishlists as $item)
                <div class="card">
                    <img src="{{ asset('Asset/' . $item->destination->cover_image) }}" alt="{{ $item->destination->name }}">
                    <div class="content">
                        <h3>{{ $item->destination->name }}</h3>
                        <p>{{ $item->destination->short_desc }}</p>
                    </div>
                    <div class="actions" style="display: flex; gap: 0.5rem; padding: 1rem;">
                        <a href="{{ url('/destination/'.$item->destination->id) }}" class="btn primary" style="flex: 1; text-align: center;">Lihat</a>
                        
                        <form action="{{ route('wishlist.destroy', $item->id) }}" method="POST" style="flex: 1;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn" style="background: #fee2e2; color: #ef4444; width: 100%;">Hapus</button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection