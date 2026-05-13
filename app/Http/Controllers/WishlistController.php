<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index() {
        // Mengambil wishlist milik user yang sedang login saja
        $wishlists = Wishlist::where('user_id', Auth::id())->with('destination')->get();
        return view('wishlist.index', compact('wishlists'));
    }

    public function store($id) {
        // Cek apakah destinasi ini sudah ada di wishlist user
        $exists = Wishlist::where('user_id', Auth::id())->where('destination_id', $id)->first();

        if (!$exists) {
            Wishlist::create([
                'user_id' => Auth::id(),
                'destination_id' => $id
            ]);
            return redirect()->back()->with('success', 'Berhasil ditambahkan ke wishlist!');
        }

        return redirect()->back()->with('info', 'Destinasi sudah ada di wishlist kamu.');
    }

    public function destroy($id) {
        $wishlist = Wishlist::where('user_id', Auth::id())->where('id', $id)->first();
        if ($wishlist) { $wishlist->delete(); }
        return redirect()->back()->with('success', 'Berhasil dihapus dari wishlist.');
    }
}
