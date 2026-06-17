<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelRoom extends Model
{
    protected $fillable = [
        'hotel_id',
        'type',
        'price_per_night',
        'capacity',
        'available_rooms',
        'description',
    ];

    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    public function bookingItems()
    {
        return $this->morphMany(BookingItem::class, 'bookable');
    }
}
