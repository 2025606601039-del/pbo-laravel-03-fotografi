<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PreviewGallery extends Model
{
    protected $fillable = [
        'booking_id',
        'title',
        'file_path',
        'watermark_text',
        'is_watermarked',
        'uploaded_at',
    ];

    protected function casts(): array
    {
        return [
            'is_watermarked' => 'boolean',
            'uploaded_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(Revision::class);
    }
}
