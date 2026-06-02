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

<section class="relative z-20 px-4 -mt-10 sm:-mt-16 mb-12">
    <div class="container mx-auto max-w-4xl">
        <div class="bg-white/95 dark:bg-gray-800/95 backdrop-blur-md rounded-2xl shadow-2xl p-3 flex flex-col md:flex-row gap-3 border border-gray-100 dark:border-gray-700 transition-colors duration-300">
            
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" id="searchInput" placeholder="Ketik destinasi wisata atau nama kuliner..." 
                    class="w-full pl-11 pr-4 py-3.5 rounded-xl border-none bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-2 focus:ring-green-500 transition-all outline-none">
            </div>
            
            <div class="hidden md:block w-px bg-gray-200 dark:bg-gray-700 my-2"></div>
            
            <div class="relative w-full md:w-72 flex-shrink-0">
                <select id="categorySelect" 
                    class="w-full px-4 py-3.5 rounded-xl border-none bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-white focus:ring-2 focus:ring-green-500 transition-all outline-none cursor-pointer appearance-none font-medium">
                    <option value="all">🌍 Semua Kategori</option>
                    <option value="wisata">🏖️ Rekomendasi Wisata</option>
                    <option value="kuliner">🍜 Jelajah Kuliner</option>
                </select>
                <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                    <svg class="h-4 w-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </div>
            </div>
            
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
    // 1. Ambil elemen dengan nama ID yang tepat
    const searchInput = document.getElementById('searchInput');
    const categorySelect = document.getElementById('categorySelect'); // <-- Diubah di sini
    
    const defaultWisata = document.getElementById('wisata'); 
    const defaultKuliner = document.getElementById('kuliner'); 
    
    const searchResultsSection = document.getElementById('searchResultsSection');
    const searchResultsGrid = document.getElementById('searchResultsGrid');

    function fetchResults() {
        // 1. Gunakan .trim() agar spasi kosong tidak dihitung sebagai ketikan
        const keyword = searchInput ? searchInput.value.trim() : '';
        const category = categorySelect ? categorySelect.value : 'all';

        // Jika form benar-benar kosong, kembalikan tampilan seperti semula
        if (keyword === '' && category === 'all') {
            if(defaultWisata) defaultWisata.style.display = 'block';
            if(defaultKuliner) defaultKuliner.style.display = 'block';
            if(searchResultsSection) searchResultsSection.style.display = 'none';
            return;
        }

        // Memanggil API
        fetch(`/api/search?keyword=${keyword}&category=${category}`)
            .then(response => response.json())
            .then(data => {
                
                // 2. PENGAMAN RACE CONDITION
                // Cek sekali lagi: Apakah saat data ini sampai, kotak pencarian sudah keburu dikosongkan oleh user?
                // Jika iya, batalkan proses penampilan hasil pencariannya.
                if (searchInput.value.trim() === '' && categorySelect.value === 'all') {
                    return;
                }

                // Sembunyikan bagian bawaan, tampilkan bagian pencarian
                if(defaultWisata) defaultWisata.style.display = 'none';
                if(defaultKuliner) defaultKuliner.style.display = 'none';
                if(searchResultsSection) searchResultsSection.style.display = 'block';

                if(searchResultsGrid) {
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
                }
            })
            .catch(error => console.error('Gagal mengambil data pencarian:', error));
    }

    // 3. Pasang pendeteksi ketikan
    if (searchInput) {
        searchInput.addEventListener('input', fetchResults);
    }
    
    // <-- Diubah di sini
    if (categorySelect) {
        categorySelect.addEventListener('change', fetchResults);
    }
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