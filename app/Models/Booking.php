<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    protected $fillable = [
        'booking_code',
        'user_id',
        'client_name',
        'client_phone',
        'media_package_id',
        'photographer_id',
        'session_date',
        'start_time',
        'end_time',
        'location',
        'total_price',
        'down_payment_amount',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'session_date' => 'date',
            'total_price' => 'integer',
            'down_payment_amount' => 'integer',
        ];
    }

    public function mediaPackage(): BelongsTo
    {
        return $this->belongsTo(MediaPackage::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function photographer(): BelongsTo
    {
        return $this->belongsTo(Photographer::class);
    }

    public function previewGalleries(): HasMany
    {
        return $this->hasMany(PreviewGallery::class);
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(Revision::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
