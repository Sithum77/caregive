<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed the products table with Care Link's initial medical equipment items.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Wheelchair',
                'description' => 'Comfortable foldable wheelchair for daily use.',
                'price' => 35000,
                'stock' => 15,
                'image' => 'images/wheel.png',
            ],
            [
                'name' => 'Walker',
                'description' => 'Sturdy metal walker for mobility assistance.',
                'price' => 7500,
                'stock' => 25,
                'image' => 'images/walk.png',
            ],
            [
                'name' => 'Adjustable Medical Bed',
                'description' => 'Electric adjustable bed for patients at home.',
                'price' => 120000,
                'stock' => 8,
                'image' => 'images/bed.jpg',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['name' => $product['name']],
                $product
            );
        }
    }
}
