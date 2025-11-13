<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gallery;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $galleryItems = [
            ['title' => 'Hotel Lobby', 'image' => 'images/gallery1.jpg', 'description' => 'Lobi hotel yang elegan'],
            ['title' => 'Swimming Pool', 'image' => 'images/gallery2.jpg', 'description' => 'Kolam renang outdoor'],
            ['title' => 'Restaurant', 'image' => 'images/gallery3.jpg', 'description' => 'Restoran dengan menu internasional'],
            ['title' => 'Spa Center', 'image' => 'images/gallery4.jpg', 'description' => 'Pusat spa dan relaksasi'],
            ['title' => 'Conference Room', 'image' => 'images/gallery5.jpg', 'description' => 'Ruang konferensi modern'],
            ['title' => 'Gym', 'image' => 'images/gallery6.jpg', 'description' => 'Pusat kebugaran lengkap'],
            ['title' => 'Garden', 'image' => 'images/gallery7.jpg', 'description' => 'Taman hotel yang indah'],
            ['title' => 'Bar', 'image' => 'images/gallery8.jpg', 'description' => 'Bar dengan berbagai minuman'],
        ];

        foreach ($galleryItems as $item) {
            Gallery::create($item);
        }
    }
}