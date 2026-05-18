<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DestinationController;
use Illuminate\Http\Request;

// Jalur publik (tidak butuh token)
Route::post('/login', [AuthController::class, 'login']);

// Jalur privat (WAJIB bawa token JWT, kita siapkan untuk nanti)
Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    // Nanti rute untuk mengambil, menambah, atau menghapus data wisata via API akan kita taruh di dalam sini

    // Rute untuk mengambil daftar wisata yang dilindungi token
    Route::get('/wisata', [DestinationController::class, 'index']); // <-- Tambahkan baris ini
});

// 1. Contoh Penerapan Fitur "Basic Auth" (Menggunakan Email & Password via Header Postman)
Route::middleware('auth.basic')->get('/demo-basic-auth', function () {
    return response()->json([
        'status' => 'success',
        'metode' => 'Basic Auth (HTTP Standard)',
        'pesan' => 'Kamu berhasil masuk menggunakan pengamanan Basic Auth!'
    ]);
});

// 2. Contoh Penerapan Fitur "API Key" (Menggunakan Kunci Rahasia di Header)
Route::get('/demo-api-key', function (Request $request) {
    // Memeriksa apakah ada header bernama 'X-API-KEY' dengan nilai rahasia ini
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