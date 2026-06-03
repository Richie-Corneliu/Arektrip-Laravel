<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    // Kolom yang diizinkan untuk diisi
    protected $fillable = [
        'user_id',
        'destination_id',
        'customer_name',
        'visit_date',
        'quantity',
        'total_price',
        'notes',
        'status',
    ];

    // Memberi tahu Laravel bahwa pesanan ini milik sebuah Destinasi
    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }
}