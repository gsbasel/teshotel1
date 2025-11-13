<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            ['title' => 'Tips Liburan Nyaman di Hotel', 'content' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit...', 'image' => 'images/blog1.jpg', 'author' => 'Admin Hotel'],
            ['title' => 'Fasilitas Terbaru Hotel Kami', 'content' => 'Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua...', 'image' => 'images/blog2.jpg', 'author' => 'Marketing'],
            ['title' => 'Promo Spesial Akhir Tahun', 'content' => 'Ut enim ad minim veniam, quis nostrud exercitation ullamco...', 'image' => 'images/blog3.jpg', 'author' => 'Sales Manager'],
        ];

        foreach ($posts as $post) {
            Post::create($post);
        }
    }
}