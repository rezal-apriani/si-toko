<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Mengisi data barang per ketegori.
     */
    public function run(): void
    {
        $data = [
            'Makanan' => [
                ['Beras Premium 5 kg', 'dus', 72000, 40],
                ['Mi Instan Goreng', 'pcs', 3500, 200],
                ['Gula Pasir 1 kg', 'kg', 17500, 60],
                ['Minyak Goreng 2 liter', 'liter', 36000, 8],
                ['Biskuit Kelapa', 'pcs', 9500, 75],
            ],
            'Minuman' => [
                ['Air Mineral 600 ml', 'pcs', 4000, 150],
                ['Kopi Bubuk 200 g', 'pcs', 15000, 5],
                ['Teh Celup isi 25', 'pcs', 8000, 90],
                ['Susu UHT 1 liter', 'liter', 19500, 30],
                ['Sirup Jeruk', 'pcs', 22000, 12],
            ],
            'Kebutuhan Rumah Tangga' => [
                ['Deterjen Bubuk 1 kg', 'kg', 24000, 45],
                ['Sabun Cuci Piring', 'pcs', 13500, 3],
                ['Pembersih Lantai', 'pcs', 16000, 25],
                ['Tisu Gulung isi 4', 'pcs', 18000, 50],
            ],
            'Alat Tulis' => [
                ['Buku Tulis 38 lembar', 'pcs', 5000, 300],
                ['Pulpen Hitam', 'pcs', 3000, 250],
                ['Pensil 2B', 'pcs', 2500, 7],
                ['Penghapus', 'pcs', 2000, 120],
                ['Map Plastik', 'pcs', 3500, 80],
            ],
            'Perawatan Diri' => [
                ['Sampo 170 ml', 'pcs', 21000, 35],
                ['Pasta Gigi 190 g', 'pcs', 14500, 60],
                ['Sabun Mandi Batang', 'pcs', 4500, 9],
                ['Sikat Gigi', 'pcs', 8500, 70],
                ['Losion 200 ml', 'pcs', 27000, 15],
            ],
        ];

        $number = 1;

        foreach ($data as $categoryName => $products) {
            $category = Category::where('name', $categoryName)->firstOrFail();

            foreach ($products as [$name, $unit, $price, $stock]) {
                Product::create([
                    'category_id' => $category->id,
                    'code' => 'BRG-'.str_pad($number++, 5, '0', STR_PAD_LEFT),
                    'name' => $name,
                    'unit' => $unit,
                    'price' => $price,
                    'stock' => $stock,
                ]);
            }
        }
    }
}
