<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use Auditable;
     protected $auditInclude = ['name'];
    protected $fillable = [
        'name',

    ];
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
