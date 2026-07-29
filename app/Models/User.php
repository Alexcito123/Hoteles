<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Booking;
use App\Models\LoyaltyPoint;
use App\Models\Notification;
use App\Models\PointTransaction;
use App\Models\Review;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function loyaltyPoint()
    {
        return $this->hasOne(LoyaltyPoint::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function pointTransactions()
    {
        return $this->hasMany(PointTransaction::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function currentTier(): string
    {
        return $this->loyaltyPoint?->tier ?? LoyaltyPoint::TIER_BRONZE;
    }

    public function tierBadge(): string
    {
        return match ($this->currentTier()) {
            LoyaltyPoint::TIER_BRONZE => 'Bronce',
            LoyaltyPoint::TIER_SILVER => 'Plata',
            LoyaltyPoint::TIER_GOLD => 'Oro',
            default => 'Bronce',
        };
    }

    public function tierColor(): string
    {
        return match ($this->currentTier()) {
            LoyaltyPoint::TIER_BRONZE => '#CD7F32',
            LoyaltyPoint::TIER_SILVER => '#A0A0A0',
            LoyaltyPoint::TIER_GOLD => '#FFD700',
            default => '#CD7F32',
        };
    }
}
