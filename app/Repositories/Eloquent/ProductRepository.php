<?php

namespace App\Repositories\Eloquent;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Support\Collection;

class ProductRepository implements ProductRepositoryInterface
{
    public function findBySku(string $sku): ?Product
    {
        return Product::where('sku', $sku)->first();
    }

    public function upsert(Collection $products): void
    {
        $rows = $products->map(function ($product) {
            if (isset($product['meta']) && is_array($product['meta'])) {
                $product['meta'] = json_encode($product['meta']);
            }

            return $product;
        })->toArray();

        Product::upsert(
            $rows,
            ['sku'],
            ['name', 'description', 'cost_price', 'sell_price', 'stock', 'incoming_stock', 'supplier_code', 'updated_at']
        );
    }
}
