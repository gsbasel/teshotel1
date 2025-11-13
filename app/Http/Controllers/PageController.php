<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Gallery;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $featuredRooms = Room::where('status', 'available')->take(3)->get();
        return view('home', compact('featuredRooms'));
    }

    // TAMBAHKAN METHOD INI
    public function about()
    {
        return view('about');
    }

    public function gallery()
    {
        $galleryItems = Gallery::latest()->get();
        return view('gallery', compact('galleryItems'));
    }
}