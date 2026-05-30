<?php

namespace Database\Seeders;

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

        Product::insert([
            [
                'name' => 'Classic White Shirt',
                'description' => 'A comfortable cotton shirt with a timeless design.',
                'price' => 199000.00,
                'stock' => 25,
                'image' => 'images/products/shirt-white.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Blue Denim Jeans',
                'description' => 'Durable denim jeans with a slim fit and soft finish.',
                'price' => 299000.00,
                'stock' => 18,
                'image' => 'images/products/jeans-blue.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Leather Wallet',
                'description' => 'Premium leather wallet with multiple card slots and coin pocket.',
                'price' => 149000.00,
                'stock' => 40,
                'image' => 'images/products/wallet-leather.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Running Sneakers',
                'description' => 'Lightweight sneakers designed for comfort during everyday runs.',
                'price' => 399000.00,
                'stock' => 12,
                'image' => 'images/products/sneakers-running.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Smartwatch Series 5',
                'description' => 'Smartwatch with health tracking, notifications, and long battery life.',
                'price' => 1299000.00,
                'stock' => 8,
                'image' => 'images/products/smartwatch-series5.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
