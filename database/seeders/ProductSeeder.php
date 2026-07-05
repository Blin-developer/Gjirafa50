<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'iPhone 15 Pro Max - 256GB - Titanium Gray',
                'badge' => 'HOT',
                'image_path' => 'products/iphone_15_pro.png',
                'regular_price' => 1499.00,
                'discount_percentage' => 10,
            ],
            [
                'name' => 'Samsung Galaxy S24 Ultra - 512GB - Titanium Black',
                'badge' => 'NEW',
                'image_path' => 'products/samsung_galaxy_s24.png',
                'regular_price' => 1399.00,
                'discount_percentage' => 15,
            ],
            [
                'name' => 'Sony WH-1000XM5 Wireless Noise Cancelling Over-Ear Headphones',
                'badge' => 'SALE',
                'image_path' => 'products/sony_headphones.png',
                'regular_price' => 399.00,
                'discount_percentage' => 20,
            ],
            [
                'name' => 'Apple Watch Series 9 - 45mm GPS - Starlight Sport Band',
                'badge' => '24H',
                'image_path' => 'products/apple_watch.png',
                'regular_price' => 449.00,
                'discount_percentage' => 0,
            ],
        ];

        foreach ($products as $productData) {
            Product::create($productData);
        }
    }
}
