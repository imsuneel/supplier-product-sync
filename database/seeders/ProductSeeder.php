<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $samples = [
            [
                'sku' => 'SKU-1001',
                'name' => 'Sample Widget A',
                'description' => 'Initial sample product A',
                'cost_price' => 120.00,
                'sell_price' => 150.00,
                'stock' => 10,
                'incoming_stock' => 0,
                'supplier_code' => 'SUPP1',
            ],
            [
                'sku' => 'SKU-1002',
                'name' => 'Sample Widget B',
                'description' => 'Initial sample product B',
                'cost_price' => 80.00,
                'sell_price' => 100.00,
                'stock' => 5,
                'incoming_stock' => 2,
                'supplier_code' => 'SUPP1',
            ],
            [
                'sku' => 'SKU-2001',
                'name' => 'Sample Widget C',
                'description' => 'Initial sample product C',
                'cost_price' => 60.00,
                'sell_price' => 80.00,
                'stock' => 50,
                'incoming_stock' => 50,
                'supplier_code' => 'SUPP1',
            ],
        ];

        foreach ($samples as $s) {
            Product::updateOrCreate(['sku' => $s['sku']], $s);
        }
    }
}
