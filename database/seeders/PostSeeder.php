<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        Post::create([
            'title' => 'Menjelajahi Keindahan Alam Nusantara yang Belum Terjamah',
            'content' => 'Indonesia memiliki sejuta pesona alam yang tersembunyi. Dari ujung barat hingga ujung timur, keindahan pantai dan pegunungan menawarkan potensi wisata luar biasa bagi para petualang lokal maupun mancanegara.',
            'category' => 'Travel',
            'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800',
            'publisher' => 'Budi Hermawan',
        ]);

        Post::create([
            'title' => 'Perkembangan Teknologi AI yang Mengubah Cara Kita Bekerja dan Belajar',
            'content' => 'Kecerdasan buatan (AI) kini bukan lagi sekadar alat bantu, melainkan sudah terintegrasi ke dalam berbagai sektor industri mulai dari kesehatan hingga pembuatan konten kreatif.',
            'category' => 'Teknologi',
            'image' => 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=800',
            'publisher' => 'Tecnologia.id',
        ]);
    }
}