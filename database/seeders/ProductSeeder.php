<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $electronics = Category::where('slug', 'electronics')->first();
        $fashion = Category::where('slug', 'fashion')->first();
        $home = Category::where('slug', 'home-living')->first();

        $products = [
            [
                'category_id' => $electronics->id ?? 1,
                'name' => 'Smartphone Pro Max',
                'description' => 'A powerful smartphone with an amazing camera and long-lasting battery.',
                'price' => 1299.99,
                'stock' => 50,
                'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?q=80&w=600&auto=format&fit=crop'
            ],
            [
                'category_id' => $electronics->id ?? 1,
                'name' => 'Wireless Noise Cancelling Headphones',
                'description' => 'Premium wireless headphones with industry-leading noise cancellation.',
                'price' => 299.50,
                'stock' => 100,
                'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?q=80&w=600&auto=format&fit=crop'
            ],
            [
                'category_id' => $fashion->id ?? 2,
                'name' => 'Classic Leather Jacket',
                'description' => 'A timeless leather jacket made from genuine leather.',
                'price' => 199.00,
                'stock' => 25,
                'image' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?q=80&w=600&auto=format&fit=crop'
            ],
            [
                'category_id' => $fashion->id ?? 2,
                'name' => 'Running Sneakers',
                'description' => 'Lightweight and comfortable sneakers for your daily run.',
                'price' => 89.99,
                'stock' => 200,
                'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=600&auto=format&fit=crop'
            ],
            [
                'category_id' => $home->id ?? 3,
                'name' => 'Minimalist Wooden Chair',
                'description' => 'A beautifully crafted wooden chair that fits any modern interior.',
                'price' => 145.00,
                'stock' => 15,
                'image' => 'https://images.unsplash.com/photo-1503602642458-232111445657?q=80&w=600&auto=format&fit=crop'
            ],
            [
                'category_id' => $home->id ?? 3,
                'name' => 'Ceramic Coffee Mug',
                'description' => 'Handmade ceramic mug, perfect for your morning coffee.',
                'price' => 18.50,
                'stock' => 150,
                'image' => 'https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?q=80&w=600&auto=format&fit=crop'
            ]
        ];

        foreach ($products as $product) {
            Product::create([
                'category_id' => $product['category_id'],
                'name' => $product['name'],
                'slug' => Str::slug($product['name']),
                'description' => $product['description'],
                'price' => $product['price'],
                'stock' => $product['stock'],
                'image' => $product['image'],
            ]);
        }
    }
}
