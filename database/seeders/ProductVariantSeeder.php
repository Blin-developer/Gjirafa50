<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class ProductVariantSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing variants
        ProductVariant::query()->delete();

        // Map of product name patterns to variants
        $variantMap = [
            'iPhone' => [
                'capacity' => ['128GB', '256GB', '512GB', '1TB'],
                'prices'   => [0, 100, 200, 400],
            ],
            'Samsung' => [
                'capacity' => ['128GB', '256GB', '512GB'],
                'prices'   => [0, 80, 160],
            ],
            'MacBook' => [
                'capacity' => ['256GB SSD', '512GB SSD', '1TB SSD'],
                'prices'   => [0, 150, 350],
            ],
            'iPad' => [
                'capacity' => ['64GB', '256GB'],
                'prices'   => [0, 120],
            ],
            'Watch' => [
                'color'  => ['Zi', 'Argjend', 'Ari', 'Kaltër'],
                'prices' => [0, 20, 50, 10],
            ],
            'AirPods' => [
                'color'  => ['Bardhë', 'Zi'],
                'prices' => [0, 0],
            ],
            'Laptop' => [
                'capacity' => ['256GB SSD', '512GB SSD', '1TB SSD'],
                'prices'   => [0, 100, 200],
            ],
            'TV' => [
                'color'  => ['E zezë', 'E bardhë'],
                'prices' => [0, 0],
            ],
        ];

        $products = Product::all();

        foreach ($products as $product) {
            $matched = false;

            foreach ($variantMap as $keyword => $config) {
                if (stripos($product->name, $keyword) !== false) {
                    if (isset($config['capacity'])) {
                        foreach ($config['capacity'] as $i => $cap) {
                            ProductVariant::create([
                                'product_id'       => $product->id,
                                'color'            => null,
                                'capacity'         => $cap,
                                'additional_price' => $config['prices'][$i] ?? 0,
                                'stock'            => rand(5, 50),
                            ]);
                        }
                    } elseif (isset($config['color'])) {
                        foreach ($config['color'] as $i => $color) {
                            ProductVariant::create([
                                'product_id'       => $product->id,
                                'color'            => $color,
                                'capacity'         => null,
                                'additional_price' => $config['prices'][$i] ?? 0,
                                'stock'            => rand(5, 50),
                            ]);
                        }
                    }
                    $matched = true;
                    break;
                }
            }

            // Products without specific variants - add generic color options
            if (!$matched) {
                $colors = ['E zezë', 'E bardhë', 'Gri'];
                foreach ($colors as $i => $color) {
                    ProductVariant::create([
                        'product_id'       => $product->id,
                        'color'            => $color,
                        'capacity'         => null,
                        'additional_price' => 0,
                        'stock'            => rand(3, 30),
                    ]);
                }
            }
        }

        $this->command->info('Product variants seeded successfully!');
    }
}
