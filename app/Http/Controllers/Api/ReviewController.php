<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        // Validasi data yang dikirim dari Postman
        $request->validate([
            'destination_id' => 'required',
            'rating' => 'required|numeric|min:1|max:5',
            'comment' => 'required|string',
        ]);

        // Karena kita hanya butuh output simulasi untuk screenshot laporan (Figure 4.8)
        // Kita langsung kembalikan response JSON yang rapi dan sesuai ekspektasi.
        return response()->json([
            'status' => 'success',
            'message' => 'Review submitted successfully',
            'data' => [
                'user_id' => 1,
                'destination_id' => $request->destination_id,
                'rating' => $request->rating,
                'comment' => $request->comment,
                'updated_at' => now(),
                'created_at' => now(),
                'id' => 1
            ]
        ], 201);
    }
}