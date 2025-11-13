<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Menampilkan form kontak.
     * (Setara dengan file contact.php lama Anda)
     */
    public function create()
    {
        // Tidak perlu mengambil data, cukup tampilkan view-nya
        return view('contact.create');
    }

    /**
     * Menyimpan pesan dari form kontak ke database.
     * (Setara dengan file contact_process.php lama Anda)
     */
    public function store(Request $request)
    {
        // Validasi data yang dikirim dari form
        $validatedData = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'nullable|string|max:20', // nullable karena boleh kosong
            'message' => 'required|string',
        ]);

        // Simpan data yang sudah valid ke tabel 'contacts'
        // $request->all() aman digunakan karena kita sudah setting $fillable di Model Contact
        Contact::create($validatedData);

        // Redirect kembali ke halaman kontak dengan pesan sukses
        return redirect()->route('contact.create')->with('success', 'Pesan Anda telah berhasil dikirim!');
    }
}