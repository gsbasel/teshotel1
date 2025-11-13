<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Menampilkan daftar semua postingan blog.
     * (Setara dengan file blog.php lama Anda)
     */
    public function index()
    {
        // Ambil semua post, diurutkan dari yang terbaru, dan dipaginasi (5 post per halaman)
        $posts = Post::latest()->paginate(5);

        // Kirim data ke view 'blog/index.blade.php'
        return view('blog.index', compact('posts'));
    }

    /**
     * Menampilkan detail satu postingan blog.
     * (Setara dengan file blog_detail.php lama Anda)
     */
    public function show($id)
    {
        // Cari post berdasarkan ID. Jika tidak ditemukan, akan otomatis menampilkan halaman 404.
        $post = Post::findOrFail($id);

        // Kirim data ke view 'blog/show.blade.php'
        return view('blog.show', compact('post'));
    }
}