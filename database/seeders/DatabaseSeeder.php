<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create categories
        $categories = Category::create([
            'name' => 'Pakaian',
            'slug' => 'pakaian',
        ]);
        $accessories = Category::create([
            'name' => 'Aksesoris',
            'slug' => 'aksesoris',
        ]);
        $electronics = Category::create([
            'name' => 'Elektronik',
            'slug' => 'elektronik',
        ]);

        // Create users
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'password',
            'is_admin' => true,
        ]);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        // Create products
        Product::insert([
            [
                'name' => 'Classic White Shirt',
                'slug' => 'classic-white-shirt',
                'description' => 'A comfortable cotton shirt with a timeless design.',
                'price' => 199000.00,
                'stock' => 25,
                'image' => 'classic-white-shirt.webp',
                'category_id' => $categories->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Blue Denim Jeans',
                'slug' => 'blue-denim-jeans',
                'description' => 'Durable denim jeans with a slim fit and soft finish.',
                'price' => 299000.00,
                'stock' => 18,
                'image' => 'blue-denim-jeans.jpg',
                'category_id' => $categories->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Leather Wallet',
                'slug' => 'leather-wallet',
                'description' => 'Premium leather wallet with multiple card slots and coin pocket.',
                'price' => 149000.00,
                'stock' => 40,
                'image' => 'leather-wallet.jpg',
                'category_id' => $accessories->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Running Sneakers',
                'slug' => 'running-sneakers',
                'description' => 'Lightweight sneakers designed for comfort during everyday runs.',
                'price' => 399000.00,
                'stock' => 12,
                'image' => 'running-sneakers.webp',
                'category_id' => $categories->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Smartwatch Series 5',
                'slug' => 'smartwatch-series-5',
                'description' => 'Smartwatch with health tracking, notifications, and long battery life.',
                'price' => 1299000.00,
                'stock' => 8,
                'image' => 'smartwatch-series-5.webp',
                'category_id' => $electronics->id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
