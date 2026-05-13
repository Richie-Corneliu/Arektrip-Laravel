<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Review extends Model
{
    use HasFactory;

    protected $fillable = ['destination_id', 'customer_name', 'rating', 'comment'];

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }
}
