<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create demo Admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@demo.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        // Create demo Customer user
        User::create([
            'name' => 'Customer',
            'email' => 'customer@demo.com',
            'password' => bcrypt('password'),
            'role' => 'customer'
        ]);

        // Create demo products
        Product::create([
            'name' => 'iPhone 15',
            'price' => 1200.00,
            'stock' => 5,
            'description' => 'Latest Apple iPhone with A17 chip.',
            'image' => 'images/iphone15.jpg',
        ]);

        Product::create([
            'name' => 'Samsung Galaxy S23',
            'price' => 1000.00,
            'stock' => 8,
            'description' => 'High-end Samsung smartphone with AMOLED display.',
            'image' => 'images/samsung_s23.jpg',
        ]);

        Product::create([
            'name' => 'Google Pixel 8',
            'price' => 900.00,
            'stock' => 10,
            'description' => 'Google’s flagship phone with stock Android experience.',
            'image' => 'images/pixel8.jpg',
        ]);
    }
}
