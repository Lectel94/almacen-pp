<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MilestoneNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'total_orders',
        'milestone',
        'order_id',
        'shown'
    ];

    protected $casts = [
        'shown' => 'boolean'
    ];

    // Relación con la orden - VERIFICAR QUE ESTÉ CORRECTA
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function scopePending($query)
    {
        return $query->where('shown', false);
    }
}
