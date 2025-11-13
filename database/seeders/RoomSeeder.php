<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            ['room_type' => 'Standard Room', 'description' => 'Kamar standar dengan fasilitas lengkap', 'price' => 500000.00, 'image' => 'images/room1.jpg'],
            ['room_type' => 'Deluxe Room', 'description' => 'Kamar deluxe dengan view kota', 'price' => 750000.00, 'image' => 'images/room2.jpg'],
            ['room_type' => 'Suite Room', 'description' => 'Suite mewah dengan ruang tamu terpisah', 'price' => 1200000.00, 'image' => 'images/room3.jpg'],
            ['room_type' => 'Family Room', 'description' => 'Kamar keluarga yang luas', 'price' => 900000.00, 'image' => 'images/room4.jpg'],
            ['room_type' => 'Honeymoon Suite', 'description' => 'Suite romantis untuk pasangan', 'price' => 1500000.00, 'image' => 'images/room5.jpg'],
            ['room_type' => 'Presidential Suite', 'description' => 'Suite termewah dengan fasilitas VIP', 'price' => 2500000.00, 'image' => 'images/room6.jpg'],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
    }
}