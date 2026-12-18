<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // 4 produk awal
            ['name' => 'Kaos Sablon Polos', 'price' => 75000, 'stock' => 20],
            ['name' => 'Kaos Sablon Custom', 'price' => 100000, 'stock' => 15],
            ['name' => 'Totebag Sablon', 'price' => 45000, 'stock' => 25],
            ['name' => 'Totebag Premium', 'price' => 65000, 'stock' => 10],

            // Kaos
            ['name' => 'Kaos Oversize Premium', 'price' => 120000, 'stock' => 18],
            ['name' => 'Kaos Cotton Combed 24s', 'price' => 85000, 'stock' => 30],
            ['name' => 'Kaos Cotton Combed 30s', 'price' => 80000, 'stock' => 25],
            ['name' => 'Kaos Raglan Custom', 'price' => 95000, 'stock' => 15],
            ['name' => 'Kaos Polos Hitam', 'price' => 70000, 'stock' => 20],
            ['name' => 'Kaos Polos Putih', 'price' => 70000, 'stock' => 20],
            ['name' => 'Kaos Anak Custom', 'price' => 65000, 'stock' => 25],
            ['name' => 'Kaos Couple Custom', 'price' => 175000, 'stock' => 12],
            ['name' => 'Kaos Event Komunitas', 'price' => 90000, 'stock' => 20],
            ['name' => 'Kaos Typography', 'price' => 95000, 'stock' => 15],

            // Totebag
            ['name' => 'Totebag Kanvas Natural', 'price' => 55000, 'stock' => 25],
            ['name' => 'Totebag Kanvas Hitam', 'price' => 60000, 'stock' => 20],
            ['name' => 'Totebag Custom Nama', 'price' => 70000, 'stock' => 15],
            ['name' => 'Totebag Mini', 'price' => 40000, 'stock' => 20],
            ['name' => 'Totebag Premium Zipper', 'price' => 85000, 'stock' => 12],

            // Merchandise dan apparel lainnya
            ['name' => 'Hoodie Sablon Custom', 'price' => 185000, 'stock' => 10],
            ['name' => 'Sweater Sablon', 'price' => 165000, 'stock' => 10],
            ['name' => 'Jaket Varsity Custom', 'price' => 275000, 'stock' => 8],
            ['name' => 'Topi Baseball Custom', 'price' => 75000, 'stock' => 15],
            ['name' => 'Topi Bucket Custom', 'price' => 85000, 'stock' => 12],
            ['name' => 'Pouch Kanvas Sablon', 'price' => 40000, 'stock' => 20],
            ['name' => 'Tumbler Custom', 'price' => 95000, 'stock' => 15],
            ['name' => 'Mug Sablon Custom', 'price' => 45000, 'stock' => 20],
            ['name' => 'Lanyard Custom', 'price' => 25000, 'stock' => 30],
            ['name' => 'Gantungan Kunci Custom', 'price' => 15000, 'stock' => 40],
            ['name' => 'Mousepad Custom', 'price' => 35000, 'stock' => 20],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(
                ['name' => $product['name']],
                [
                    'price' => $product['price'],
                    'stock' => $product['stock'],
                ]
            );
        }
    }
}
