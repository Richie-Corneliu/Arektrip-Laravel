<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        // 2. Ambil email dan password
        $credentials = $request->only('email', 'password');

        // 3. Cek ke database dan buat token (menggunakan penjaga 'api' yang kita atur tadi)
        $token = Auth::guard('api')->attempt($credentials);

        // 4. Jika salah, kembalikan pesan eror 401 (Unauthorized)
        if (!$token) {
            return response()->json([
                'status' => 'error',
                'message' => 'Email atau password salah',
            ], 401);
        }

        // 5. Jika sukses, kembalikan data user beserta token JWT-nya
        return response()->json([
            'status' => 'success',
            'user' => Auth::guard('api')->user(),
            'authorization' => [
                'token' => $token,
                'type' => 'bearer',
            ]
        ]);
    }
    
    public function logout()
    {
        Auth::guard('api')->logout();
        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil logout',
        ]);
    }
}