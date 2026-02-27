<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create categories
        $electronics = Category::create([
            'name' => 'Elektronik',
            'description' => 'Produk elektronik dan gadget'
        ]);

        $furniture = Category::create([
            'name' => 'Furniture',
            'description' => 'Perabotan kantor dan rumah'
        ]);

        $stationery = Category::create([
            'name' => 'ATK',
            'description' => 'Alat Tulis Kantor'
        ]);

        // Create products
        Product::create([
            'category_id' => $electronics->id,
            'code' => 'ELK-001',
            'name' => 'Laptop Dell Latitude',
            'description' => 'Laptop untuk kebutuhan kantor',
            'stock' => 15,
            'minimum_stock' => 5,
            'price' => 12000000,
            'unit' => 'unit'
        ]);

        Product::create([
            'category_id' => $electronics->id,
            'code' => 'ELK-002',
            'name' => 'Mouse Wireless',
            'description' => 'Mouse wireless Logitech',
            'stock' => 50,
            'minimum_stock' => 20,
            'price' => 150000,
            'unit' => 'pcs'
        ]);

        Product::create([
            'category_id' => $furniture->id,
            'code' => 'FUR-001',
            'name' => 'Meja Kantor',
            'description' => 'Meja kantor ukuran standar',
            'stock' => 8,
            'minimum_stock' => 3,
            'price' => 2500000,
            'unit' => 'unit'
        ]);

        Product::create([
            'category_id' => $stationery->id,
            'code' => 'ATK-001',
            'name' => 'Pulpen Joyko',
            'description' => 'Pulpen tinta hitam',
            'stock' => 100,
            'minimum_stock' => 50,
            'price' => 3000,
            'unit' => 'pcs'
        ]);

        Product::create([
            'category_id' => $stationery->id,
            'code' => 'ATK-002',
            'name' => 'Kertas A4',
            'description' => 'Kertas A4 70 gram',
            'stock' => 30,
            'minimum_stock' => 15,
            'price' => 45000,
            'unit' => 'rim'
        ]);
    }
}
