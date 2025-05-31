<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'code' => 'P001', 
                'name' => 'Product 1', 
                'price' => 100000, 
                'stock' => 50,
                'status' => 'active',
                'unit' => 'pcs'
            ],
            [
                'code' => 'P002', 
                'name' => 'Product 2', 
                'price' => 150000, 
                'stock' => 30,
                'status' => 'active',
                'unit' => 'pcs'
            ],
            [
                'code' => 'P003', 
                'name' => 'Product 3', 
                'price' => 200000, 
                'stock' => 20,
                'status' => 'active',
                'unit' => 'pcs'
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}