<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = ['room_type', 'description', 'price', 'image', 'status'];

    // Definisikan relasi: satu Room punya banyak Booking
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}