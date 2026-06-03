<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'role' => 'admin',
                'password' => Hash::make('admin123'),
                'created_at' => now(),
                'updated_at' => now(),
                'is_verified ' => true,
            ],
            [
                'name' => 'Customer',
                'email' => 'customer@gmail.com',
                'role' => 'customer',
                'password' => Hash::make('customer123'),
                'created_at' => now(),
                'updated_at' => now(),
                'is_verified ' => true,

            ],
            [
                'name' => 'Customer_One',
                'email' => 'customer1@gmail.com',
                'role' => 'customer',
                'password' => Hash::make('customer1234'),
                'created_at' => now(),
                'updated_at' => now(),
                'is_verified ' => true,

            ],
        ]);
    }
}
