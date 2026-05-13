<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        // Mengambil data reservasi terbaru beserta data destinasinya
        $reservations = Reservation::with('destination')->latest()->get();
        return view('admin.reservations.index', compact('reservations'));
    }

    public function verify($id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->update(['status' => 'Lunas']);

        return redirect()->back()->with('success', 'Pembayaran berhasil diverifikasi!');
    }

    public function cancel($id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->update(['status' => 'Dibatalkan']);

        return redirect()->back()->with('danger', 'Pesanan telah dibatalkan.');
    }
}