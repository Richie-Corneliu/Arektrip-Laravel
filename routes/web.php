<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Controller Publik / Klien
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ReviewController;

// Controller Pengelola / Admin
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DestinationController as AdminDestinationController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;

// Import Middleware Proteksi Web Admin Resmi Kita
use App\Http\Middleware\IsAdmin;

/*
|--------------------------------------------------------------------------
| ArekTrip Web Routes — Refactored & Secured
|--------------------------------------------------------------------------
*/

// =========================================================================
// 1. JALUR PUBLIK (Dapat Diakses Semua Pengunjung Tanpa Login)
// =========================================================================

// Halaman Beranda ArekTrip
Route::get('/', [DestinationController::class, 'index'])->name('home');

// Halaman Detail Tempat Wisata & Kuliner
Route::get('/destination/{id}', [DestinationController::class, 'show'])->name('destination.show');

// Halaman Informasi Singkat (About)
Route::get('/about', function () {
    return view('about');
})->name('about');

// Fitur Pencarian Dinamis Terintegrasi (Real-time Search)
Route::get('/api/search', [DestinationController::class, 'search'])->name('api.search');


// =========================================================================
// 2. JALUR PRIVAT USER (Wajib Login Sesi Aplikasi)
// =========================================================================
Route::middleware(['auth'])->group(function () {
    
    // Alur Reservasi Tiket & Invoice Pembayaran
    Route::get('/checkout/{id}', [ReservationController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/{id}', [ReservationController::class, 'store'])->name('checkout.store');
    Route::get('/invoice/{id}', [ReservationController::class, 'invoice'])->name('invoice');

    // Fitur Pengiriman Ulasan / Review Destinasi
    Route::post('/destination/{id}/review', [ReviewController::class, 'store'])->name('reviews.store');

    // Dashboard Profil Bawaan Sistem Autentikasi
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware(['verified'])->name('dashboard');

    // Manajemen Akun & Update Profil (Breeze Standard)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Fitur Favorit (Wishlist) & Pencatatan Riwayat Perjalanan
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{id}', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{id}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
    Route::get('/reservasi/riwayat', [ReservationController::class, 'history'])->name('reservasi.riwayat');
});


// =========================================================================
// 3. JALUR KHUSUS ADMIN (Wajib Login & Wajib Lolos Validasi IsAdmin)
// =========================================================================
Route::middleware(['auth', IsAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    
    // Halaman Utama Panel Kontrol Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Manajemen Destinasi Wisata Baru & CRUD Data
    Route::get('/destinations', [AdminDestinationController::class, 'index'])->name('destinations.index');
    Route::get('/destinations/create', [AdminDestinationController::class, 'create'])->name('destinations.create');
    Route::post('/destinations', [AdminDestinationController::class, 'store'])->name('destinations.store');
    Route::get('/destinations/{id}/edit', [AdminDestinationController::class, 'edit'])->name('destinations.edit');
    Route::put('/destinations/{id}', [AdminDestinationController::class, 'update'])->name('destinations.update');
    Route::delete('/destinations/{id}', [AdminDestinationController::class, 'destroy'])->name('destinations.destroy');

    // Panel Kelola Data Reservasi & Verifikasi Transaksi Tiket
    Route::get('/reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
    Route::patch('/reservations/{id}/verify', [AdminReservationController::class, 'verify'])->name('reservations.verify');
    Route::patch('/reservations/{id}/cancel', [AdminReservationController::class, 'cancel'])->name('reservations.cancel');
});

// Pintu Gerbang Sistem Autentikasi Utama
require __DIR__.'/auth.php';