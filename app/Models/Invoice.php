<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'booking_id',
        'invoice_number',
        'subtotal',
        'discount',
        'tax',
        'total',
        'status',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
        ];
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function user()
    {
        return $this->hasOneThrough(User::class, Booking::class, 'id', 'id', 'booking_id', 'user_id');
    }

    public static function generateNumber(): string
    {
        $last = self::orderBy('id', 'desc')->value('invoice_number');
        $next = $last ? (int) substr($last, -5) + 1 : 1;
        return 'FAC-' . now()->year . '-' . str_pad($next, 5, '0', STR_PAD_LEFT);
    }
}
