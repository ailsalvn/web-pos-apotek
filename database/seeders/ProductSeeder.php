<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil semua kategori sekaligus, key by name
        $categories = Category::pluck('id', 'name');

        $products = [
            // Obat Bebas
            [
                'sku'            => 'OB-001',
                'name'           => 'Paracetamol 500mg',
                'category_id'    => $categories['Obat Bebas'],
                'description'    => 'Obat penurun demam dan pereda nyeri',
                'purchase_price' => 5000,
                'selling_price'  => 8000,
                'stock'          => 100,
                'minimum_stock'  => 10,
                'unit'           => 'strip',
                'expired_date'   => now()->addMonths(24),
            ],
            [
                'sku'            => 'OB-002',
                'name'           => 'Antasida Doen',
                'category_id'    => $categories['Obat Bebas'],
                'description'    => 'Obat maag dan asam lambung',
                'purchase_price' => 4000,
                'selling_price'  => 6500,
                'stock'          => 80,
                'minimum_stock'  => 10,
                'unit'           => 'strip',
                'expired_date'   => now()->addMonths(20),
            ],

            // Obat Keras
            [
                'sku'            => 'OK-001',
                'name'           => 'Amoxicillin 500mg',
                'category_id'    => $categories['Obat Keras'],
                'description'    => 'Antibiotik untuk infeksi bakteri',
                'purchase_price' => 12000,
                'selling_price'  => 18000,
                'stock'          => 50,
                'minimum_stock'  => 10,
                'unit'           => 'strip',
                'expired_date'   => now()->addMonths(18),
            ],
            [
                'sku'            => 'OK-002',
                'name'           => 'Metformin 500mg',
                'category_id'    => $categories['Obat Keras'],
                'description'    => 'Obat diabetes tipe 2',
                'purchase_price' => 8000,
                'selling_price'  => 13000,
                'stock'          => 60,
                'minimum_stock'  => 10,
                'unit'           => 'strip',
                'expired_date'   => now()->addMonths(22),
            ],

            // Alat Kesehatan
            [
                'sku'            => 'AK-001',
                'name'           => 'Masker Medis',
                'category_id'    => $categories['Alat Kesehatan'],
                'description'    => 'Masker medis 3 lapis',
                'purchase_price' => 15000,
                'selling_price'  => 25000,
                'stock'          => 200,
                'minimum_stock'  => 20,
                'unit'           => 'box',
                'expired_date'   => null,
            ],
            [
                'sku'            => 'AK-002',
                'name'           => 'Termometer Digital',
                'category_id'    => $categories['Alat Kesehatan'],
                'description'    => 'Termometer digital infrared',
                'purchase_price' => 85000,
                'selling_price'  => 120000,
                'stock'          => 30,
                'minimum_stock'  => 5,
                'unit'           => 'pcs',
                'expired_date'   => null,
            ],

            // Suplemen
            [
                'sku'            => 'SP-001',
                'name'           => 'Enervon C',
                'category_id'    => $categories['Suplemen'],
                'description'    => 'Suplemen vitamin C dan B kompleks',
                'purchase_price' => 35000,
                'selling_price'  => 45000,
                'stock'          => 20,
                'minimum_stock'  => 5,
                'unit'           => 'botol',
                'expired_date'   => now()->addMonths(18),
            ],
            [
                'sku'            => 'SP-002',
                'name'           => 'Blackmores Vitamin D3',
                'category_id'    => $categories['Suplemen'],
                'description'    => 'Suplemen vitamin D3 1000 IU',
                'purchase_price' => 120000,
                'selling_price'  => 165000,
                'stock'          => 25,
                'minimum_stock'  => 5,
                'unit'           => 'botol',
                'expired_date'   => now()->addMonths(24),
            ],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(['sku' => $product['sku']], $product);
        }
    }
}