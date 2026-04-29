<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShirtSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('shirts')->insert([
            [
                'name' => 'Classic White Cotton Shirt',
                'description' => 'A timeless white cotton shirt designed for everyday comfort and effortless style. Perfect for both casual and semi-formal occasions.',
                'price' => 20,
                'discount_price' => 18,
                'category' => 'Casual',
                'image' => 'uploads/1776075133_19.jpg',
                'in_stock' => 6,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Striped Formal Dress Shirt',
                'description' => 'Elegant formal shirt featuring subtle horizontal stripes, tailored for a sharp and professional look. Ideal for office wear and formal events.',
                'price' => 13,
                'discount_price' => 10,
                'category' => 'Formal',
                'image' => 'uploads/1776082913_88.jpg',
                'in_stock' => 7,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Premium Black Slim Fit Shirt',
                'description' => 'Sleek black slim-fit shirt crafted for a modern and confident style. Perfect for evening outings and special occasions.',
                'price' => 30,
                'discount_price' => 25,
                'category' => 'New Arrival',
                'image' => 'uploads/1776162717_15.jpg',
                'in_stock' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Casual Blue Everyday Shirt',
                'description' => 'Relaxed-fit blue shirt made with breathable fabric for all-day comfort. A perfect choice for daily wear and casual outings.',
                'price' => 22,
                'discount_price' => 19,
                'category' => 'Casual',
                'image' => 'uploads/1776162717_15.jpg',
                'in_stock' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
