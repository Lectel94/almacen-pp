<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;

class ProductStockMovements extends Model
{

   

    protected $fillable = [
        'product_id',
        'movement_type',
        'quantity',
        'description',
        'stock_actual',
        'stock_despues',



    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }



}
