<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Coupon extends Model
{

    use Auditable;

    protected $fillable = [
        'code', 'discount_amount', 'is_percentage', 'expires_at',
        'min_purchase', 'max_uses', 'current_uses', 'user_limit',
        'is_active', 'applicable_to', 'description', 'type'
    ];

    protected $casts = [
        'is_percentage' => 'boolean',
        'is_active' => 'boolean',
        'expires_at' => 'datetime'
    ];

    // Relación con usos
    public function usages()
    {
        return $this->hasMany(CouponUsage::class);
    }

    // Métodos de validación
    public function isValidFor(User $user, float $subtotal )
    {
        return $this->isActive() &&
               !$this->isExpired() &&
               $this->hasRemainingUses() &&
               $this->userCanUse($user) &&
               $this->meetsMinimumPurchase($subtotal);
    }

    protected function isActive(): bool
    {
        return $this->is_active;
    }

    protected function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    protected function hasRemainingUses(): bool
    {
        return !$this->max_uses || $this->current_uses < $this->max_uses;
    }

    protected function userCanUse(User $user): bool
    {
        if (!$this->user_limit) return true;

        $usageCount = $this->usages()
            ->where('user_id', $user->id)
            ->count();

        return $usageCount < $this->user_limit;
    }

    protected function meetsMinimumPurchase(?float $amount): bool
    {
        return !$amount || !$this->min_purchase || $amount >= $this->min_purchase;
    }

    // Registrar uso
    public function recordUsage(User $user, ?Order $order, float $discountAmount, float $purchaseAmount)
    {
        $this->increment('current_uses');

        return $this->usages()->create([
            'user_id' => $user->id,
            'order_id' => $order?->id,
            'discount_amount' => $discountAmount,
            'purchase_amount' => $purchaseAmount
        ]);
    }

    // Generar código automático
    public static function generateCode(int $length = 8): string
    {
        do {
            $code = strtoupper(Str::random($length));
        } while (self::where('code', $code)->exists());

        return $code;
    }
}
