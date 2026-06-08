<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, $id = null)
    {
        // 1. Ambil destination_id secara fleksibel (dari URL parameter web ATAU dari body JSON Postman)
        $destinationId = $id ?? $request->destination_id;
        
        // Masukkan kembali ke dalam request agar bisa divalidasi oleh Laravel
        $request->merge(['destination_id' => $destinationId]);

        // 2. Otomatis isi customer_name jika user sudah login (lewat Web Session atau JWT Postman)
        if (auth()->check() && !$request->has('customer_name')) {
            $request->merge(['customer_name' => auth()->user()->name]);
        }

        // 3. Proses Validasi yang adaptif
        $request->validate([
            'destination_id' => 'required|integer',
            'customer_name'  => 'required|string|max:255',
            'rating'         => 'required|integer|min:1|max:5',
            'comment'        => 'required|string|max:1000',
        ]);

        // 4. Simpan ke database
        $review = Review::create([
            'destination_id' => $request->destination_id,
            'customer_name'  => $request->customer_name,
            'rating'         => $request->rating,
            'comment'        => $request->comment,
            // Opsional: jika tabel review-mu punya kolom user_id untuk mengikat ke akun login
            'user_id'        => auth()->id(), 
        ]);

        // 5. Respons Pintar: Jika diakses via Postman / API, kembalikan data JSON
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Terima kasih! Ulasanmu berhasil dikirim.',
                'data'    => $review
            ], 21);
        }

        // 6. Jika diakses via Web Browser biasa, lakukan redirect back seperti semula
        return redirect()->back()->with('success', 'Terima kasih! Ulasanmu berhasil dikirim.');
    }
}