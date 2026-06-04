<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(['destination_id' => 'required']);

        return response()->json([
            'status' => 'success',
            'message' => 'Destination added to wishlist successfully',
            'data' => [
                'user_id' => 1,
                'destination_id' => $request->destination_id,
                'created_at' => now(),
                'updated_at' => now(),
                'id' => 1
            ]
        ], 201);
    }
}