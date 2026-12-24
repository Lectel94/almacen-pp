<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{

    /* use Auditable;

    protected $auditInclude = [
        'order_id',
        'issued_date',
        'total_amount',
        'paid',
        'payment_method',
        'coupon_code',
        'discount_amount',

    ]; */

    protected $fillable = [
        'order_id',
        'issued_date',
        'total_amount',
        'paid',
        'payment_method',
        'coupon_code',
        'discount_amount',
        'mail_send'

    ];


    public function order()
    {
        return $this->belongsTo(Order::class);
    }

}
