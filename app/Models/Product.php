<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name_en', 'name_id', 'slug', 'description_en', 'description_id',
        'category', 'base_price', 'material_prices', 'finishing_prices',
        'labor_cost', 'images',
    ];

    protected $casts = [
        'material_prices' => 'array',
        'finishing_prices' => 'array',
        'images' => 'array',
        'base_price' => 'decimal:2',
        'labor_cost' => 'decimal:2',
    ];
}
