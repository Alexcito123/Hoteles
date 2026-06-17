<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = [
        'name', 'description', 'total_price', 'regular_price',
        'discount_percentage', 'image', 'highlights', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'highlights' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function items()
    {
        return $this->hasMany(PackageItem::class);
    }

    public function getSavingsAttribute()
    {
        return $this->regular_price - $this->total_price;
    }
}
