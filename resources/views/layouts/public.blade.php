<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ArekTrip — Wisata & Kuliner Surabaya</title>
  <link rel="icon" type="image/png" href="{{ asset('Asset/Logo.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <link rel="stylesheet" href="{{ asset('styles.css') }}">
</head>
<body>

  <header class="header">
    <div class="container navbar">
      <a class="logo" href="{{ url('/') }}">
        <img src="{{ asset('Asset/Logo.png') }}" alt="Logo ArekTrip">
        <span>ArekTrip</span>
      </a>
      <nav class="nav">
        <a href="{{ url('/') }}#wisata">Wisata</a>
        <a href="{{ url('/') }}#kuliner">Kuliner</a>

        <style>
          .nav-wishlist {
              color: white;
              text-decoration: none;
              margin-right: 1.5rem;
              font-weight: 500;
              padding: 0.5rem 1rem;
              border-radius: 20px;
              transition: background-color 0.3s ease, color 0.3s ease;
              display: inline-flex;
              align-items: center;
              gap: 0.4rem;
          }

          /* Efek saat di-hover: Latar belakang jadi putih transparan, teks tetap putih */
          .nav-wishlist:hover {
              background-color: rgba(255, 255, 255, 0.2); 
              color: white; 
          }

          /* Menyulap tombol form logout agar terlihat seperti tautan teks biasa */
          .logout-btn {
              background: none;
              border: none;
              padding: 0;
              margin: 0;
              font: inherit;
              color: inherit;
              cursor: pointer;
              text-decoration: none;
          }
        </style>

        @auth
          <a href="{{ url('/dashboard') }}">Profil</a>
          <a href="{{ route('wishlist.index') }}" class="nav-wishlist">❤️ Wishlist Saya</a>
        @else
          <a href="{{ route('login') }}">Login</a>
        @endauth
        
      </nav>
      <button id="theme-toggle" class="icon-btn" aria-label="Ganti tema">
        <span class="icon-sun">☀️</span><span class="icon-moon">🌙</span>
      </button>
    </div>
  </header>

  @yield('content')

  <footer class="footer">
    <div class="container">
      © <span id="y"></span> ArekTrip
    </div>
  </footer>

  <script src="{{ asset('script.js') }}"></script>
  <script>document.getElementById('y').textContent = new Date().getFullYear()</script>
</body>
</html>