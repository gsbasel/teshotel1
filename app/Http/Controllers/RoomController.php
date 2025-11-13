<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    // Menampilkan daftar semua kamar (seperti rooms.php)
    public function index()
    {
        $rooms = Room::where('status', 'available')->get();
        return view('rooms.index', compact('rooms'));
    }

    // Menampilkan detail satu kamar (seperti room_detail.php)
    public function show($id)
    {
        // findOrFail akan otomatis menampilkan 404 jika tidak ditemukan
        $room = Room::findOrFail($id);
        return view('rooms.show', compact('room'));
    }
}