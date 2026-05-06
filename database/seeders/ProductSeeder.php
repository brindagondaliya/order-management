<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'iPhone 15',
                'description' => 'Apple iPhone 15 128GB',
                'price' => 79999.00,
                'stock' => 50,
            ],
            [
                'name' => 'Samsung Galaxy S24',
                'description' => 'Samsung Galaxy S24 256GB',
                'price' => 69999.00,
                'stock' => 30,
            ],
            [
                'name' => 'MacBook Pro M3',
                'description' => 'Apple MacBook Pro 14 inch M3 chip',
                'price' => 199999.00,
                'stock' => 15,
            ],
            [
                'name' => 'OnePlus 12',
                'description' => 'OnePlus 12 256GB',
                'price' => 64999.00,
                'stock' => 40,
            ],
            [
                'name' => 'Sony WH-1000XM5',
                'description' => 'Sony Noise Cancelling Headphones',
                'price' => 29999.00,
                'stock' => 25,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
