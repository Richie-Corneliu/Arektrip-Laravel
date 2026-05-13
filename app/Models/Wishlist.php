<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    protected $fillable = ['user_id', 'destination_id'];

    public function destination() {
        return $this->belongsTo(Destination::class);
    }
}
