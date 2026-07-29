<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code', 'name', 'description', 'type', 'value',
        'min_amount', 'max_uses', 'max_uses_per_user',
        'starts_at', 'expires_at', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function usages()
    {
        return $this->hasMany(CouponUsage::class);
    }

    public function isValid(int $userId, ?float $cartTotal = null): bool
    {
        if (!$this->is_active) return false;

        if ($this->starts_at && now()->lt($this->starts_at)) return false;
        if ($this->expires_at && now()->gt($this->expires_at)) return false;

        if ($this->max_uses && $this->usages()->count() >= $this->max_uses) return false;

        if ($this->max_uses_per_user) {
            $userUses = $this->usages()->where('user_id', $userId)->count();
            if ($userUses >= $this->max_uses_per_user) return false;
        }

        if ($cartTotal !== null && $this->min_amount && $cartTotal < $this->min_amount) return false;

        return true;
    }

    public function calculateDiscount(float $cartTotal): float
    {
        if ($this->type === 'percentage') {
            return round($cartTotal * ($this->value / 100), 2);
        }

        return min($this->value, $cartTotal);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            });
    }
}
