<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Flight extends Model
{
    protected $fillable = [
        'airline_id',
        'flight_number',
        'origin',
        'destination',
        'departure_date',
        'departure_time',
        'arrival_time',
        'price',
        'available_seats',
    ];

    protected function casts(): array
    {
        return [
            'departure_date' => 'date',
            'departure_time' => 'datetime:H:i',
            'arrival_time' => 'datetime:H:i',
        ];
    }

    public function airline()
    {
        return $this->belongsTo(Airline::class);
    }

    public function bookingItems()
    {
        return $this->morphMany(BookingItem::class, 'bookable');
    }
}
