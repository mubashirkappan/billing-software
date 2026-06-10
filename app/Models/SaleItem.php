<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    protected $fillable = [
        'product_id',
        'quantity',
        'amount',
        'total',
    ];

    protected $casts = [];
}
