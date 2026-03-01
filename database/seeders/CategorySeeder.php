<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Obat Bebas',     'description' => 'Obat yang dapat dibeli tanpa resep dokter'],
            ['name' => 'Obat Keras',     'description' => 'Obat yang harus dibeli dengan resep dokter'],
            ['name' => 'Alat Kesehatan', 'description' => 'Berbagai macam alat kesehatan'],
            ['name' => 'Suplemen',       'description' => 'Vitamin dan suplemen makanan'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['name' => $category['name']], $category);
        }
    }
}