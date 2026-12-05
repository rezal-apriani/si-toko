<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Mengisi kategori barang.
     */
    public function run(): void
    {
        $categories = [
                ['name' => 'Makanan', 'description' => 'Makanan ringan dan bahan makanan'],
                ['name' => 'Minuman', 'description' => 'Minuman kemasan dan bubuk'],
                ['name' => 'Kebutuhan Rumah Tangga', 'description' => 'Sabun, deterjen, dan perlengkapan rumah'],
                ['name' => 'Alat Tulis', 'description' => 'Perlengkapan sekolah dan kantor'],
                ['name' => 'Perawatan Diri', 'description' => 'Sampo, pasta gigi, dan sejenisnya'],
            ];

            foreach ($categories as $category) {
                Category::create($category);
        }
    }

}
