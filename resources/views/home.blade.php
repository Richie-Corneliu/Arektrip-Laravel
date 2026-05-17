@extends('layouts.public')

@section('content')
<section class="hero">
  <video autoplay muted loop playsinline class="hero-bg">
    <source src="{{ asset('Asset/surabaya.mp4') }}" type="video/mp4">
  </video>

  <div class="container hero-grid">
    <div>
      <h1>Jelajah <em>Wisata</em> & <em>Kuliner</em> Favorit di Surabaya</h1>
      <p>ArekTrip membantu kamu menemukan tempat seru dan makanan khas yang wajib dicoba.</p>

      <div class="cta">
        <a class="btn primary" href="#wisata">Mulai Eksplor</a>
        <a class="btn" href="{{ url('/about') }}">Pelajari ArekTrip</a>
      </div>
    </div>
  </div>
</section>

<section class="container" style="margin-top: -30px; position: relative; z-index: 10; margin-bottom: 2rem;">
  <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 max-w-2xl mx-auto -mt-16 relative z-10 border border-gray-100 dark:border-gray-700">
      
      <input type="text" id="searchInput" placeholder="Ketik nama wisata atau kuliner" 
            class="w-full p-3 rounded-md bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-800 dark:text-gray-200 focus:ring-2 focus:ring-green-500 outline-none mb-4">
      
      <select id="categorySelect" 
              class="w-full md:w-1/2 p-3 rounded-md bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-800 dark:text-gray-200 focus:ring-2 focus:ring-green-500 outline-none">
          <option value="all">Semua Kategori</option>
          <option value="wisata">Wisata</option>
          <option value="kuliner">Kuliner</option>
      </select>
  </div>

  </div>
</section>

<section id="searchResultsSection" class="section container" style="display: none;">
  <h2 style="color: #10b981;">Hasil Eksplorasi</h2>
  <div class="grid" id="searchResultsGrid">
      </div>
</section>

<section id="wisata" class="section container">
  <h2>Rekomendasi Wisata</h2>
  <div class="grid">
    @foreach ($wisata as $item)
    <div class="card">
      <img src="{{ asset('Asset/' . $item->cover_image) }}" alt="{{ $item->name }}">

      <div class="content">
        <h3>{{ $item->name }}</h3>
        <p>{{ Str::limit($item->short_desc, 100) }}</p>
      </div>

      <div class="actions">
        <a href="{{ route('destination.show', $item->id) }}" class="btn primary">Lihat Selengkapnya</a>
      </div>
    </div>
    @endforeach
  </div>
</section>

<section id="kuliner" class="section container">
  <h2>Rekomendasi Kuliner</h2>
  <div class="grid">
    @foreach ($kuliner as $item)
    <div class="card">
      <img src="{{ asset('Asset/' . $item->cover_image) }}" alt="{{ $item->name }}">

      <div class="content">
        <h3>{{ $item->name }}</h3>
        <p>{{ Str::limit($item->short_desc, 100) }}</p>
      </div>

      <div class="actions">
        <a href="{{ route('destination.show', $item->id) }}" class="btn primary">Lihat Selengkapnya</a>
      </div>
    </div>
    @endforeach
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');
    
    const defaultWisata = document.getElementById('wisata'); // Bagian wisata bawaan
    const defaultKuliner = document.getElementById('kuliner'); // Bagian kuliner bawaan
    
    const searchResultsSection = document.getElementById('searchResultsSection');
    const searchResultsGrid = document.getElementById('searchResultsGrid');

    // Fungsi utama untuk menarik data
    function fetchResults() {
        const keyword = searchInput.value;
        const category = categoryFilter.value;

        // Jika form kosong, kembalikan tampilan seperti semula
        if (keyword === '' && category === 'all') {
            defaultWisata.style.display = 'block';
            defaultKuliner.style.display = 'block';
            searchResultsSection.style.display = 'none';
            return;
        }

        // Memanggil API yang kita buat di Tahap 1 & 2
        fetch(`/api/search?keyword=${keyword}&category=${category}`)
            .then(response => response.json())
            .then(data => {
                // Sembunyikan bagian bawaan, tampilkan bagian pencarian
                defaultWisata.style.display = 'none';
                defaultKuliner.style.display = 'none';
                searchResultsSection.style.display = 'block';

                // Bersihkan hasil pencarian sebelumnya
                searchResultsGrid.innerHTML = ''; 

                // Jika data tidak ditemukan
                if(data.length === 0) {
                    searchResultsGrid.innerHTML = '<p style="grid-column: 1/-1; text-align:center; color: #666; font-size: 1.1rem; padding: 2rem;">Yahh, destinasi yang kamu cari belum ada di ArekTrip.</p>';
                    return;
                }

                // Cetak kartu untuk setiap data yang ditemukan
                data.forEach(item => {
                    const priceFormatted = new Intl.NumberFormat('id-ID').format(item.price);
                    // Potong deskripsi agar tidak terlalu panjang
                    const shortDesc = item.short_desc ? item.short_desc.substring(0, 80) + '...' : '';

                    const card = `
                    <div class="card">
                        <img src="/Asset/${item.cover_image}" alt="${item.name}">
                        <div class="content">
                            <h3>${item.name}</h3>
                            <p>${shortDesc}</p>
                        </div>
                        <div class="actions">
                            <a href="/destination/${item.id}" class="btn primary">Lihat Selengkapnya</a>
                        </div>
                    </div>`;
                    
                    searchResultsGrid.innerHTML += card;
                });
            });
    }

    // Pasang "Telinga" agar fungsi dipanggil setiap kali kamu mengetik atau mengganti dropdown
    searchInput.addEventListener('input', fetchResults);
    categoryFilter.addEventListener('change', fetchResults);
});
</script>

<section class="container section">
    <h2 style="margin-bottom: 1.5rem;">Eksplorasi Lewat Peta</h2>
    <div id="map" style="width: 100%; height: 500px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);"></div>
</section>

<script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&callback=initMap" async defer></script>

<script>
    function initMap() {
        // Koordinat tengah Kota Surabaya (Tugu Pahlawan)
        const surabaya = { lat: -7.2458, lng: 112.7378 };
        
        const map = new google.maps.Map(document.getElementById("map"), {
            zoom: 12,
            center: surabaya,
            styles: [ /* Kamu bisa menambahkan Map Style custom dari Snazzy Maps di sini agar lebih keren */ ]
        });

        // Mengambil data dari Laravel ke JavaScript
        const locations = @json($allDestinations);

        locations.forEach(location => {
            if(location.latitude && location.longitude) {
                const marker = new google.maps.Marker({
                    position: { lat: parseFloat(location.latitude), lng: parseFloat(location.longitude) },
                    map: map,
                    title: location.name,
                    icon: location.category === 'wisata' ? 'http://maps.google.com/mapfiles/ms/icons/green-dot.png' : 'http://maps.google.com/mapfiles/ms/icons/red-dot.png'
                });

                const infoWindow = new google.maps.InfoWindow({
                    content: `<div style="color: #333;"><strong>${location.name}</strong><br><small>${location.category}</small></div>`
                });

                marker.addListener("click", () => {
                    infoWindow.open(map, marker);
                });
            }
        });
    }
</script>

@endsection