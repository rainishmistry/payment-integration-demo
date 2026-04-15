<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Product::create([
            'name' => 'Premium Laravel Course',
            'description' => 'Learn how to build scalable applications with Laravel.',
            'price' => 49.99,
            'currency' => 'USD',
        ]);

        \App\Models\Product::create([
            'name' => 'Stripe Integration Guide',
            'description' => 'Master Stripe payments in Laravel.',
            'price' => 19.99,
            'currency' => 'USD',
        ]);
    }
}
