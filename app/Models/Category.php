<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{

     use Auditable;

    protected $auditInclude = [
        'name'
    ];

    protected $fillable = [
        'name',

    ];

    public function getProductStockCountAttribute()
    {
        return $this->products()->where('stock', '>', 0)->where('active', 1)->count();
    }


    public function products()
    {
        return $this->hasMany(Product::class);
    }

}
