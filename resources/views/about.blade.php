@extends('layouts.public')

@section('content')
<section class="section" style="padding-top: 4rem; padding-bottom: 4rem;">
  <div class="container">
    
    <div style="text-align: center; margin-bottom: 4rem;">
      <h1 style="font-size: 2.8rem; margin-bottom: 1rem; color: #1f2937;">Tentang <span style="color: #10b981;">ArekTrip</span></h1>
      <p style="font-size: 1.1rem; color: #64748b; max-width: 600px; margin: 0 auto; line-height: 1.6;">
        Digitalisasi keindahan tersembunyi Surabaya. Temukan sejarah, budaya, dan rasa asli Kota Pahlawan melalui kacamata digital yang modern dan praktis.
      </p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-bottom: 4rem;">
      <div class="card" style="padding: 2.5rem; background: #fff; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <h3 style="color: #10b981; margin-top: 0; font-size: 1.5rem;">Visi Kami</h3>
        <p style="color: #475569; line-height: 1.6; margin-bottom: 0;">
          Menjadi gerbang utama pariwisata urban yang mendalam di Surabaya dengan menjembatani warisan lokal dan kemudahan akses digital.
        </p>
      </div>
      
      <div class="card" style="padding: 2.5rem; background: #fff; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <h3 style="color: #10b981; margin-top: 0; font-size: 1.5rem;">Misi Kami</h3>
        <p style="color: #475569; line-height: 1.6; margin-bottom: 0;">
          Memberikan informasi destinasi yang tervalidasi, memangkas antrean dengan pemesanan digital, dan memajukan UMKM lokal Surabaya.
        </p>
      </div>
    </div>

    <div class="card" style="padding: 3rem; margin-bottom: 4rem; background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0;">
      <h2 style="text-align: center; margin-top: 0; margin-bottom: 2.5rem; color: #1f2937;">Kenapa ArekTrip Hadir?</h2>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 3rem;">
        <div>
          <h4 style="color: #ef4444; font-size: 1.2rem; margin-top: 0;">Tantangan Wisatawan</h4>
          <p style="color: #475569; line-height: 1.6;">
            Wisatawan sering kesulitan mencari informasi valid tentang tempat bersejarah dan kuliner legendaris. Proses pemesanan tiket yang masih manual juga sering memakan waktu.
          </p>
        </div>
        <div>
          <h4 style="color: #10b981; font-size: 1.2rem; margin-top: 0;">Solusi Kami</h4>
          <p style="color: #475569; line-height: 1.6;">
            Kami menyediakan pusat digital terpadu untuk mengeksplorasi destinasi unggulan, lengkap dengan sistem pembayaran instan (QRIS) dan navigasi Google Maps yang akurat.
          </p>
        </div>
      </div>
    </div>

    <div style="text-align: center; margin-bottom: 2rem;">
      <h2 style="color: #1f2937; margin-bottom: 2rem;">Dikembangkan Oleh</h2>
      <div class="card" style="display: inline-block; padding: 2.5rem; background: #fff; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); min-width: 250px;">
        <div style="width: 80px; height: 80px; background: #10b981; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: bold; margin: 0 auto 1.5rem;">
          RC
        </div>
        <h3 style="margin: 0; color: #1f2937;">Richie Corneliu</h3>
        <p style="color: #64748b; margin-top: 0.5rem; margin-bottom: 0;">Mahasiswa & Web Developer</p>
      </div>
    </div>

  </div>
</section>
@endsection