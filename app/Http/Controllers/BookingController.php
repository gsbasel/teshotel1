<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    // Menampilkan form booking (seperti booking.php)
    public function create($room_id)
    {
        $room = Room::findOrFail($room_id);
        return view('booking.create', compact('room'));
    }

    // Memproses data booking (seperti proses_booking.php)
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'guest_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'room_id' => 'required|exists:rooms,id',
        ]);

        $room = Room::findOrFail($request->room_id);
        $days = (strtotime($request->check_out) - strtotime($request->check_in)) / (60 * 60 * 24);
        $total_price = $room->price * $days;

        // Simpan data booking
        Booking::create([
            'room_id' => $request->room_id,
            'guest_name' => $request->guest_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'total_price' => $total_price,
        ]);

        // Redirect ke halaman sukses atau home dengan pesan
        return redirect('/')->with('success', 'Pemesanan Anda berhasil! Kami akan segera menghubungi Anda.');
    }
}