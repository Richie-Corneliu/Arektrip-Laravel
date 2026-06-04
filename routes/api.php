<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DestinationController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\WishlistController;
use App\Http\Controllers\Api\AdminController; // <-- PASTIKAN BARIS INI ADA!
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. JALUR PUBLIK (Tidak butuh Token JWT)
// ==========================================
Route::post('/login', [AuthController::class, 'login']);


// ==========================================
// 2. JALUR API KEY (Sesuai Laporan Bab 4)
// ==========================================
// Membungkus route destinations dengan pengecekan API Key manual
Route::get('/destinations', function (Request $request) {
    // Cek header X-API-KEY
    $apiKey = $request->header('X-API-KEY');
    
    // Jika API Key kosong atau salah
    if ($apiKey !== 'test') {
        return response()->json([
            'status' => 'error',
            'message' => 'Unauthorized. X-API-KEY is missing or invalid.'
        ], 401);
    }

    // Jika API Key benar, panggil controller
    return app()->make(DestinationController::class)->index();
});


// ==========================================
// 3. JALUR PRIVAT (WAJIB bawa Token JWT)
// ==========================================
Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Rute baru agar Postman Figure 4.8 dan 4.9 tidak error 404!
    Route::post('/reviews', [ReviewController::class, 'store']);
    Route::post('/wishlists', [WishlistController::class, 'store']);
});


// ==========================================
// 4. DEMO BASIC AUTH
// ==========================================
Route::middleware('auth.basic')->get('/demo-basic-auth', function () {
    return response()->json([
        'status' => 'success',
        'metode' => 'Basic Auth (HTTP Standard)',
        'pesan' => 'Kamu berhasil masuk menggunakan pengamanan Basic Auth!'
    ]);
});

// Tambahkan baris rute laporan Admin ini!
Route::middleware('auth.basic')->get('/admin/reports', [AdminController::class, 'getReports']);

// ==========================================
// 5. DEMO API KEY (Route Bawaan Sebelumnya)
// ==========================================
Route::get('/demo-api-key', function (Request $request) {
    $apiKey = $request->header('X-API-KEY');
    
    if ($apiKey !== 'test') {
        return response()->json([
            'status' => 'error',
            'pesan' => 'Akses ditolak! API Key tidak ditemukan atau salah.'
        ], 401);
    }

    return response()->json([
        'status' => 'success',
        'metode' => 'API Key Authorization',
        'pesan' => 'Kamu berhasil masuk menggunakan pengamanan API Key!'
    ]);
});