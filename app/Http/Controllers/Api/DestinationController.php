<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index()
    {
        // Menarik semua data destinasi wisata sekaligus membawa data ulasan pengunjung (relasi tabel)
        $destinations = Destination::with('reviews')->get();

        return response()->json([
            'status' => 'success',
            'pesan' => 'Berhasil mengambil data wisata ArekTrip',
            'data' => $destinations
        ]);
    }
}