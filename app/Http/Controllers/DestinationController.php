<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Destination; 

class DestinationController extends Controller
{
    // Fungsi untuk menampilkan beranda
    public function index()
    {
        // 1. Ambil HANYA data kategori "wisata" yang aktif
        $wisata = Destination::where('is_active', 1)
                             ->where('category', 'wisata')
                             ->latest()
                             ->get();
        
        // 2. Ambil HANYA data kategori "kuliner" yang aktif
        $kuliner = Destination::where('is_active', 1)
                              ->where('category', 'kuliner')
                              ->latest()
                              ->get();
        
        // Gabungkan semua untuk ditampilkan di peta
        $allDestinations = Destination::where('is_active', 1)->get();

        // 3. Kirim kedua variabel tersebut ke halaman home
        return view('home', compact('wisata', 'kuliner', 'allDestinations'));
    }

    // Fungsi untuk menampilkan halaman detail
    public function show($id)
    {
        $destination = Destination::findOrFail($id);
        return view('detail', compact('destination'));
    }

    
}