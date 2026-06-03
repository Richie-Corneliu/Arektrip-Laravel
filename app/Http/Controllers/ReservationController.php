<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Destination;
use App\Models\Reservation; // WAJIB ADA INI

class ReservationController extends Controller
{
    public function checkout($id)
    {
        $destination = Destination::findOrFail($id);
        return view('checkout', compact('destination'));
    }

    // 1. Fungsi menyimpan pesanan
    public function store(Request $request, $id)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'visit_date' => 'required|date',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500'
        ]);

        $destination = Destination::findOrFail($id);

        // Catat ke tabel reservations
        $reservation = Reservation::create([
            'user_id' => auth()->id(),
            'destination_id' => $destination->id,
            'customer_name' => $request->customer_name,
            'visit_date' => $request->visit_date,
            'quantity' => $request->quantity,
            'total_price' => $destination->price * $request->quantity, // Hitung otomatis: Harga x Jumlah
            'notes' => $request->notes,
            'status' => 'Menunggu Pembayaran',
        ]);

        // Lempar ke halaman tagihan membawa ID pesanan tersebut
        return redirect()->route('invoice', $reservation->id);
    }

    // 2. Fungsi menampilkan halaman tagihan QRIS
    public function invoice($id)
    {
        // Ambil data pesanan beserta relasi destinasinya
        $reservation = Reservation::with('destination')->findOrFail($id);
        return view('invoice', compact('reservation'));
    }

    public function history()
    {
        // Mengambil data reservasi yang hanya dimiliki oleh user yang sedang login
        // Pastikan kamu sudah mengatur relasi 'reservations' di Model User
        $reservations = auth()->user()->reservations()->latest()->get();

        return view('history', compact('reservations'));
    }
}