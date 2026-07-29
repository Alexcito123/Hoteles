<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $fillable = [
        'car_category_id',
        'brand',
        'model',
        'year',
        'price_per_day',
        'transmission',
        'seats',
        'image',
        'available_units',
        'location',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function category()
    {
        return $this->belongsTo(CarCategory::class, 'car_category_id');
    }

    public function bookingItems()
    {
        return $this->morphMany(BookingItem::class, 'bookable');
    }

    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }
}
