<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'sale_id',
        'total_amount',
        'total_items',
        'gst',
        'c_gst',
        'c_gst',
        'customer_name',
        'customer_number',
        'customer_gst',
        'payment_type',
        'employee_id',
    ];

    protected $casts = [

    ];
}
