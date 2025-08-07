<?php
// database/seeders/CategorySeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name' => 'Pertanian',
                'description' => 'Buku-buku tentang teknik pertanian, budidaya, dan teknologi pertanian modern.',
                'icon' => '🌾',
                'color' => '#4CAF50',
                'is_active' => true
            ],
            [
                'name' => 'Perikanan',
                'description' => 'Koleksi buku tentang budidaya ikan, teknologi perikanan, dan ekonomi kelautan.',
                'icon' => '🐟',
                'color' => '#2196F3',
                'is_active' => true
            ],
            [
                'name' => 'Sejarah',
                'description' => 'Buku-buku sejarah lokal, nasional, dan dokumentasi budaya.',
                'icon' => '🏛️',
                'color' => '#795548',
                'is_active' => true
            ],
            [
                'name' => 'Ekonomi',
                'description' => 'Panduan ekonomi desa, kewirausahaan, dan pengembangan UMKM.',
                'icon' => '💰',
                'color' => '#FF9800',
                'is_active' => true
            ],
            [
                'name' => 'Budaya',
                'description' => 'Dokumentasi budaya tradisional, seni, dan kearifan lokal.',
                'icon' => '🎭',
                'color' => '#9C27B0',
                'is_active' => true
            ],
            [
                'name' => 'Pariwisata',
                'description' => 'Panduan wisata lokal, pengembangan destinasi, dan promosi daerah.',
                'icon' => '🏖️',
                'color' => '#00BCD4',
                'is_active' => true
            ],
            [
                'name' => 'Teknologi',
                'description' => 'Buku tentang teknologi tepat guna dan digitalisasi desa.',
                'icon' => '💻',
                'color' => '#607D8B',
                'is_active' => true
            ],
            [
                'name' => 'Kesehatan',
                'description' => 'Panduan kesehatan masyarakat, herbal tradisional, dan gizi.',
                'icon' => '🏥',
                'color' => '#F44336',
                'is_active' => true
            ],
            [
                'name' => 'Pendidikan',
                'description' => 'Materi pendidikan, pembelajaran, dan pengembangan SDM.',
                'icon' => '📚',
                'color' => '#3F51B5',
                'is_active' => true
            ],
            [
                'name' => 'Lingkungan',
                'description' => 'Konservasi alam, pengelolaan sampah, dan pembangunan berkelanjutan.',
                'icon' => '🌱',
                'color' => '#8BC34A',
                'is_active' => true
            ]
        ];

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }
    }
}
