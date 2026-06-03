<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ArekTrip — Wisata & Kuliner Surabaya</title>
  <link type="image/png" rel="icon" href="{{ asset('Asset/Logo.png') }}">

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
              cursor: pointer;
              text-decoration: none;
          }
        </style>

        <!-- Logika Autentikasi Pintar -->
        @auth
            <!-- Menu khusus untuk User biasa -->
            @if(!(Auth::user()->role === 'admin' || Auth::user()->is_admin))
                <a href="{{ url('/dashboard') }}" class="text-white hover:text-green-200 transition-colors">Profil</a>
                <!-- Tautan Riwayat yang kamu minta -->
                <a href="{{ route('reservasi.riwayat') }}" class="text-white hover:text-green-200 transition-colors font-bold">Riwayat</a>
                <a href="{{ route('wishlist.index') }}" class="nav-wishlist">❤️ Wishlist</a>
            @endif

            <!-- Menu khusus Admin -->
            @if(Auth::user()->role === 'admin' || Auth::user()->is_admin)
                <a href="{{ url('/dashboard') }}" class="text-white hover:text-green-200 transition-colors">Profil Saya</a>
                <a href="{{ route('admin.dashboard') }}" class="text-white dark:text-green-400 !font-extrabold transition-colors duration-300">Dashboard Admin</a>
            @endif

            <!-- Tombol Logout (Berlaku Semua) -->
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn text-red-500 hover:text-red-100 dark:text-red-400 dark:hover:text-red-300 !font-extrabold transition-colors duration-300">Logout</button>
            </form>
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