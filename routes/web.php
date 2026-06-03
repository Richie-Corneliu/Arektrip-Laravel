<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Controller Publik
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\WishlistController;

// Controller Admin (Gunakan 'as' untuk memberi alias agar tidak bentrok)
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DestinationController as AdminDestinationController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;

Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('admin.dashboard');

// Rute Beranda ArekTrip
Route::get('/', [DestinationController::class, 'index'])->name('home');

// Rute Detail Destinasi
Route::get('/destination/{id}', [DestinationController::class, 'show'])->name('destination.show');

// Rute untuk menampilkan halaman checkout
Route::get('/checkout/{id}', [ReservationController::class, 'checkout'])->name('checkout');

// Rute untuk memproses data dari formulir checkout
Route::post('/checkout/{id}', [ReservationController::class, 'store'])->name('checkout.store');

Route::get('/invoice/{id}', [ReservationController::class, 'invoice'])->name('invoice');

Route::get('/about', function () {
    return view('about');
})->name('about');

// Rute untuk fitur pencarian Real-time
Route::get('/api/search', [DestinationController::class, 'search'])->name('api.search');

Route::post('/destination/{id}/review', [App\Http\Controllers\ReviewController::class, 'store'])->name('reviews.store');

// Kelompok rute khusus Admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Rute Daftar Wisata (Tabel)
    Route::get('/destinations', [AdminDestinationController::class, 'index'])->name('destinations.index');
    
    // Rute untuk Menampilkan Form Edit
    Route::get('/destinations/{id}/edit', [AdminDestinationController::class, 'edit'])->name('destinations.edit');
    
    // Rute untuk Menyimpan Perubahan Data (Gunakan method PUT)
    Route::put('/destinations/{id}', [AdminDestinationController::class, 'update'])->name('destinations.update');
    
    // Rute untuk Menghapus Data (Gunakan method DELETE)
    Route::delete('/destinations/{id}', [AdminDestinationController::class, 'destroy'])->name('destinations.destroy');

    // Rute Kelola Wisata (Tampilkan Form)
    Route::get('/destinations/create', [AdminDestinationController::class, 'create'])->name('destinations.create');

    // Rute untuk Kelola Wisata
    Route::get('/destinations/create', [AdminDestinationController::class, 'create'])->name('destinations.create');

    // Rute untuk Kelola Wisata (Tampilkan Form)
    Route::get('/destinations/create', [AdminDestinationController::class, 'create'])->name('destinations.create');
    
    // Rute untuk Menyimpan Data dari Form (PASTIKAN BARIS INI ADA)
    Route::post('/destinations', [AdminDestinationController::class, 'store'])->name('destinations.store');

    // Kelola Reservasi (Verifikasi Pembayaran)
    Route::get('/reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
    Route::patch('/reservations/{id}/verify', [AdminReservationController::class, 'verify'])->name('reservations.verify');
    Route::patch('/reservations/{id}/cancel', [AdminReservationController::class, 'cancel'])->name('reservations.cancel');

});

// --- BAGIAN BAWAAN BREEZE (BIARKAN) ---
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::middleware(['auth'])->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{id}', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{id}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
    Route::get('/reservasi/riwayat', [ReservationController::class, 'history'])->name('reservasi.riwayat');
});
});

require __DIR__.'/auth.php';