<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function getReports()
    {
        return response()->json([
            'status' => 'success',
            'message' => 'Laporan admin berhasil diambil.',
            'data' => [
                'total_users' => 150,
                'total_destinations' => 45,
                'total_reviews' => 320,
                'active_wishlists' => 89
            ]
        ], 200);
    }
}