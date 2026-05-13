<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Destination; // Memanggil tabel destinasi
use App\Models\Reservation; // Memanggil tabel reservasi

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Menghitung total data secara keseluruhan
        $totalWisata = Destination::count();
        $totalReservasi = Reservation::count();
        
        // 2. Menghitung data spesifik berdasarkan statusnya
        $pending = Reservation::where('status', 'Menunggu Pembayaran')->count();
        $paid = Reservation::where('status', 'Lunas')->count();

        // 3. Mengirimkan variabel hasil hitungan ke halaman tampilan dasbor
        return view('admin.dashboard', compact('totalWisata', 'totalReservasi', 'pending', 'paid'));
    }
}