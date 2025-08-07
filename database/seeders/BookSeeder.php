<?php
// database/seeders/BookSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Category;
use Faker\Factory as Faker;

class BookSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('id_ID');
        $categories = Category::all();

        // Sample books data
        $books = [
            [
                'title' => 'Panduan Bertani Organik Modern',
                'description' => 'Buku panduan lengkap tentang teknik bertani organik dengan metode modern yang ramah lingkungan dan menguntungkan secara ekonomi.',
                'author' => 'Dr. Agus Pertanian',
                'publisher' => 'Penerbit Tani Maju',
                'publication_year' => 2023,
                'isbn' => '978-602-123-456-7',
                'pages' => 180,
                'language' => 'Bahasa Indonesia',
                'category_id' => 1, // Pertanian
                'views_count' => 1234,
                'rating' => 4.8,
                'rating_count' => 45,
                'is_featured' => true,
                'is_active' => true
            ],
            [
                'title' => 'Sejarah Lengkap Desa Prigi',
                'description' => 'Dokumentasi sejarah desa Prigi dari masa kolonial hingga era modern, termasuk perkembangan sosial, ekonomi, dan budaya masyarakat.',
                'author' => 'Tim Sejarawan Desa',
                'publisher' => 'Desa Prigi Press',
                'publication_year' => 2022,
                'isbn' => '978-602-789-123-4',
                'pages' => 250,
                'language' => 'Bahasa Indonesia',
                'category_id' => 3, // Sejarah
                'views_count' => 987,
                'rating' => 4.9,
                'rating_count' => 32,
                'is_featured' => true,
                'is_active' => true
            ],
            [
                'title' => 'Teknologi Budidaya Ikan Modern',
                'description' => 'Panduan praktis budidaya ikan dengan teknologi modern, mulai dari pemilihan bibit hingga pemasaran hasil panen.',
                'author' => 'Prof. Laut Biru',
                'publisher' => 'Bahari Publishing',
                'publication_year' => 2023,
                'isbn' => '978-602-456-789-0',
                'pages' => 165,
                'language' => 'Bahasa Indonesia',
                'category_id' => 2, // Perikanan
                'views_count' => 756,
                'rating' => 4.7,
                'rating_count' => 28,
                'is_featured' => false,
                'is_active' => true
            ],
            [
                'title' => 'Ekonomi Digital untuk Desa',
                'description' => 'Strategi pengembangan ekonomi digital di tingkat desa, termasuk e-commerce, fintech, dan pemasaran online untuk UMKM.',
                'author' => 'Ekonom Muda Indonesia',
                'publisher' => 'Digital Village Press',
                'publication_year' => 2024,
                'isbn' => '978-602-999-888-1',
                'pages' => 145,
                'language' => 'Bahasa Indonesia',
                'category_id' => 4, // Ekonomi
                'views_count' => 234,
                'rating' => 4.6,
                'rating_count' => 15,
                'is_featured' => false,
                'is_active' => true
            ],
            [
                'title' => 'Wisata Bahari Prigi: Potensi dan Pengembangan',
                'description' => 'Analisis potensi wisata bahari di Prigi dan strategi pengembangannya untuk meningkatkan ekonomi masyarakat lokal.',
                'author' => 'Tim Pariwisata Daerah',
                'publisher' => 'Wisata Nusantara',
                'publication_year' => 2024,
                'isbn' => '978-602-777-555-2',
                'pages' => 120,
                'language' => 'Bahasa Indonesia',
                'category_id' => 6, // Pariwisata
                'views_count' => 189,
                'rating' => 4.5,
                'rating_count' => 12,
                'is_featured' => false,
                'is_active' => true
            ],
            [
                'title' => 'Budaya Tradisional Jawa Timur',
                'description' => 'Eksplorasi mendalam tentang budaya tradisional Jawa Timur, termasuk ritual, kesenian, dan filosofi hidup masyarakat.',
                'author' => 'Budayawan Lokal',
                'publisher' => 'Budaya Nusantara',
                'publication_year' => 2023,
                'isbn' => '978-602-333-444-3',
                'pages' => 200,
                'language' => 'Bahasa Indonesia',
                'category_id' => 5, // Budaya
                'views_count' => 345,
                'rating' => 4.8,
                'rating_count' => 22,
                'is_featured' => true,
                'is_active' => true
            ]
        ];

        foreach ($books as $bookData) {
            Book::create($bookData);
        }

        // Generate additional random books
        for ($i = 0; $i < 20; $i++) {
            $category = $categories->random();

            Book::create([
                'title' => $faker->sentence(rand(3, 6)),
                'description' => $faker->paragraph(3),
                'author' => $faker->name,
                'publisher' => $faker->company . ' Publishing',
                'publication_year' => $faker->numberBetween(2018, 2024),
                'isbn' => $faker->isbn13,
                'pages' => $faker->numberBetween(80, 300),
                'language' => 'Bahasa Indonesia',
                'category_id' => $category->id,
                'views_count' => $faker->numberBetween(10, 500),
                'rating' => $faker->randomFloat(1, 3.5, 5.0),
                'rating_count' => $faker->numberBetween(5, 50),
                'is_featured' => $faker->boolean(20), // 20% chance of being featured
                'is_active' => $faker->boolean(95) // 95% active
            ]);
        }
    }
}
