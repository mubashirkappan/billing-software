<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasUuids;

    protected $fillable = [
        'hsn',
        'product_code',
        'price',
        'unit',
        'gst',
        'c_gst',
        's_gst',
        'cess',
        'is_forward_gst',
        'is_stock_available',
        'available_stock',
        'swiggy_price',
        'zomato_price',
        'is_active',
    ];

    protected $casts = [
        'is_forward_gst' => 'boolean',
        'is_stock_available' => 'boolean',
        'is_active' => 'boolean',
    ];
}
