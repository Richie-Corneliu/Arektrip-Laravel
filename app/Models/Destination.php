<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    use HasFactory;

    // Daftarkan kolom yang diizinkan untuk diisi secara masal
    protected $fillable = [
        'name',
        'slug',
        'category',
        'description',
        'short_desc',
        'cover_image',
        'maps_url',
        'latitude',
        'longitude',
        'price',
        'address',
        'is_active',
    ];

    // Relasi ke tabel reviews
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

}