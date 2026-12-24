<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Auditable;

class Offer extends Model
{
    use Auditable;

    protected $auditInclude = [
        'name',
        'description',
        'discount_type',
        'discount_value',
        'start_date',
        'end_date',
        'is_active',
        'scope'
    ];

    protected $fillable = [
        'name',
        'description',
        'discount_type',
        'discount_value',
        'start_date',
        'end_date',
        'is_active',
        'scope'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_active' => 'boolean',
        'discount_value' => 'decimal:2'
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'offer_applicables')
                    ->wherePivotNull('category_id');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'offer_applicables')
                    ->wherePivotNull('product_id');
    }

    public function offerApplicables()
    {
        return $this->hasMany(OfferApplicable::class);
    }

    public function isActive()
    {
        return $this->is_active &&
               $this->start_date <= now() &&
               $this->end_date >= now();
    }

    public function calculateDiscount($originalPrice)
    {
        if ($this->discount_type === 'percentage') {
            return $originalPrice * ($this->discount_value / 100);
        }

        return $this->discount_value;
    }

    public function getDiscountedPrice($originalPrice)
    {
        $discount = $this->calculateDiscount($originalPrice);
        return max(0, $originalPrice - $discount);
    }
}
