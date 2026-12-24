<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{



     protected $fillable = [
        'order_id', 'product_id', 'quantity', 'unit_price', 'total_price','cost_unit',
        'cost_total',
    ];

     protected $casts = [
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'cost_unit' => 'decimal:4',
        'cost_total' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
