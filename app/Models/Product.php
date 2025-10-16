<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku', 'name', 'description', 'cost_price', 'sell_price',
        'stock', 'incoming_stock', 'supplier_code', 'meta',
    ];

    protected $casts = [
        'meta' => 'array',
        'cost_price' => 'decimal:2',
        'sell_price' => 'decimal:2',
    ];
}
