<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;

class ProductReplacements extends Model
{

    use Auditable;

    protected $auditInclude = [
        'order_id',
        'original_product_id',
        'replacement_product_id',
        'quantity',
        'reason'
    ];

    protected $fillable = [
        'order_id',
        'original_product_id',
        'replacement_product_id',
        'quantity',
        'reason',
            ];


    public function order()
    {
        return $this->belongsTo(Product::class);
    }


    public function original_product()
    {
        return $this->belongsTo(Product::class,'original_product_id','id');

    }

    public function replacement_product()
    {
        return $this->belongsTo(Product::class,'replacement_product_id','id');
    }

}
