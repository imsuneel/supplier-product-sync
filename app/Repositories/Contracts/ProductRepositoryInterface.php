<?php

namespace App\Repositories\Contracts;

use App\Models\Product;
use Illuminate\Support\Collection;

interface ProductRepositoryInterface
{
    public function findBySku(string $sku): ?Product;

    public function upsert(Collection $products): void;
}
