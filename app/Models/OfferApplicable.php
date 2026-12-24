<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfferApplicable extends Model
{
    protected $fillable = [
        'offer_id',
        'product_id',
        'category_id'
    ];

    public function offer()
    {
        return $this->belongsTo(Offer::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
