<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MediaPackage extends Model
{
    protected $fillable = [
        'code',
        'name',
        'package_type',
        'base_price',
        'duration_hours',
        'max_revisions',
        'edited_photo_count',
        'config_json',
    ];

    protected function casts(): array
    {
        return [
            'base_price' => 'integer',
            'duration_hours' => 'integer',
            'max_revisions' => 'integer',
            'edited_photo_count' => 'integer',
            'config_json' => 'array',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
