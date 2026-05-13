@extends('layouts.public')

@section('content')
<section class="section">
  <div class="container card" style="max-width:640px; margin: 2rem auto;">
    <div class="content">

      <h2>Tambah Wisata</h2>

      <form method="POST" action="{{ route('admin.destinations.store') }}" enctype="multipart/form-data" class="form">
        @csrf

        <label>Nama Destinasi</label>
        <input type="text" name="name" required>

        <label>Deskripsi Singkat (Tampil di Card)</label>
        <textarea name="short_desc" rows="2" required></textarea>

        <label>Deskripsi Lengkap</label>
        <textarea name="description" rows="4" required></textarea>

        <label>Link Google Maps</label>
        <input type="text" name="maps_url" required>

        <label>Kategori</label>
        <select name="category" required style="width: 100%; padding: .8rem .9rem; border-radius: 12px; border: 1px solid var(--border); background: var(--surface);">
          <option value="wisata">Wisata</option>
          <option value="kuliner">Kuliner</option>
        </select>

        <label>Harga (Rp)</label>
        <input type="number" name="price" required>

        <label>Gambar Utama (Cover)</label>
        <input type="file" name="cover_image" accept="image/*" required>

        <button type="submit" class="btn primary" style="margin-top: 1rem;">
          Simpan Destinasi
        </button>
      </form>

    </div>
  </div>
</section>
@endsection