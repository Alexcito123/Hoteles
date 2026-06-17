<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageItem extends Model
{
    protected $fillable = [
        'package_id', 'bookable_type', 'bookable_id', 'quantity',
    ];

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function bookable()
    {
        return $this->morphTo();
    }
}
