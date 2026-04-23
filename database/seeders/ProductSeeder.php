<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Premium Wireless Headphones',
            'description' => 'High-quality sound with noise cancellation technology.',
            'price' => 199.99,
            'image_url' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500',
            'stock' => 15,
        ]);

        Product::create([
            'name' => 'Minimalist Wrist Watch',
            'description' => 'Elegant design suitable for any occasion.',
            'price' => 120.00,
            'image_url' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500',
            'stock' => 25,
        ]);

        Product::create([
            'name' => 'Ergonomic Coffee Mug',
            'description' => 'Keep your coffee warm for hours with this stylish mug.',
            'price' => 25.50,
            'image_url' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=500',
            'stock' => 50,
        ]);
    }
}
