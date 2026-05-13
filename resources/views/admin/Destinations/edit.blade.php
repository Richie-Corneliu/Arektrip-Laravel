@extends('layouts.public')

@section('content')
<section class="section">
  <div class="container card" style="max-width:640px; margin: 2rem auto;">
    <div class="content">

      <h2>Edit Destinasi: {{ $destination->name }}</h2>

      <form method="POST" action="{{ route('admin.destinations.update', $destination->id) }}" enctype="multipart/form-data" class="form">
        @csrf
        @method('PUT') <label>Nama Destinasi</label>
        <input type="text" name="name" value="{{ $destination->name }}" required>

        <label>Deskripsi Singkat</label>
        <textarea name="short_desc" rows="2" required>{{ $destination->short_desc }}</textarea>

        <label>Deskripsi Lengkap</label>
        <textarea name="description" rows="4" required>{{ $destination->description }}</textarea>

        <label>Link Google Maps</label>
        <input type="text" name="maps_url" value="{{ $destination->maps_url }}" required>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
          <div>
              <label>Latitude</label>
              <input type="text" name="latitude" value="{{ old('latitude', $destination->latitude ?? '') }}" 
                    placeholder="Contoh: -7.2458" 
                    style="width: 100%; padding: 0.8rem; border-radius: 8px; border: 1px solid #ddd;">
          </div>
          <div>
              <label>Longitude</label>
              <input type="text" name="longitude" value="{{ old('longitude', $destination->longitude ?? '') }}" 
                    placeholder="Contoh: 112.7378" 
                    style="width: 100%; padding: 0.8rem; border-radius: 8px; border: 1px solid #ddd;">
          </div>
      </div>
      <p style="font-size: 0.8rem; color: #64748b; margin-top: -0.5rem; margin-bottom: 1.5rem;">
          *Tips: Kamu bisa mendapatkan koordinat ini dengan klik kanan di Google Maps lalu salin angkanya.
      </p>

        <label>Kategori</label>
        <select name="category" required style="width: 100%; padding: .8rem .9rem; border-radius: 12px; border: 1px solid var(--border); background: var(--surface);">
          <option value="wisata" {{ $destination->category == 'wisata' ? 'selected' : '' }}>Wisata</option>
          <option value="kuliner" {{ $destination->category == 'kuliner' ? 'selected' : '' }}>Kuliner</option>
        </select>

        <label>Harga (Rp)</label>
        <input type="number" name="price" value="{{ $destination->price }}" required>

        <label>Gambar Utama (Biarkan kosong jika tidak ingin mengubah foto)</label>
        <div style="margin-bottom: 0.5rem;">
            <img src="{{ asset('Asset/' . $destination->cover_image) }}" alt="Current Image" style="max-width: 150px; border-radius: 8px;">
        </div>
        <input type="file" name="cover_image" accept="image/*">

        <button type="submit" class="btn primary" style="margin-top: 1rem;">
          Simpan Perubahan
        </button>
      </form>

    </div>
  </div>
</section>
@endsection