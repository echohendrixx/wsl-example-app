<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            ['name' => 'Product 1', 'price' => 99.99, 'description' => 'First product', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Product 2', 'price' => 149.99, 'description' => 'Second product', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Product 3', 'price' => 199.99, 'description' => 'Third product', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
