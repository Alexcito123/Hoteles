<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoyaltyPoint extends Model
{
    const TIER_BRONZE = 'bronze';
    const TIER_SILVER = 'silver';
    const TIER_GOLD = 'gold';

    const TIER_THRESHOLDS = [
        self::TIER_BRONZE => 0,
        self::TIER_SILVER => 500,
        self::TIER_GOLD => 2000,
    ];

    const TIER_MULTIPLIERS = [
        self::TIER_BRONZE => 1,
        self::TIER_SILVER => 1.5,
        self::TIER_GOLD => 2,
    ];

    protected $fillable = [
        'user_id',
        'points',
        'total_earned',
        'tier',
        'last_activity_at',
    ];

    protected function casts(): array
    {
        return [
            'last_activity_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function calculateTier(int $totalEarned): string
    {
        if ($totalEarned >= self::TIER_THRESHOLDS[self::TIER_GOLD]) {
            return self::TIER_GOLD;
        }
        if ($totalEarned >= self::TIER_THRESHOLDS[self::TIER_SILVER]) {
            return self::TIER_SILVER;
        }
        return self::TIER_BRONZE;
    }

    public static function nextTier(string $currentTier): ?string
    {
        return match ($currentTier) {
            self::TIER_BRONZE => self::TIER_SILVER,
            self::TIER_SILVER => self::TIER_GOLD,
            default => null,
        };
    }

    public static function tierProgress(int $totalEarned): array
    {
        $current = self::calculateTier($totalEarned);
        $next = self::nextTier($current);

        if (!$next) {
            return ['percentage' => 100, 'current' => $current, 'next' => null];
        }

        $currentThreshold = self::TIER_THRESHOLDS[$current];
        $nextThreshold = self::TIER_THRESHOLDS[$next];
        $range = $nextThreshold - $currentThreshold;
        $progress = $totalEarned - $currentThreshold;
        $percentage = min(100, ($progress / $range) * 100);

        return [
            'percentage' => (int) $percentage,
            'current' => $current,
            'next' => $next,
            'pointsNeeded' => $nextThreshold - $totalEarned,
            'pointsInTier' => $progress,
            'pointsForNext' => $range,
        ];
    }

    public static function multiplier(string $tier): float
    {
        return self::TIER_MULTIPLIERS[$tier] ?? 1;
    }

    public function recalculateTier(): void
    {
        $tier = self::calculateTier($this->total_earned);
        if ($this->tier !== $tier) {
            $this->update(['tier' => $tier]);
        }
    }
}
