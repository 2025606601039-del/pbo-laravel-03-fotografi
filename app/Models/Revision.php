<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Revision extends Model
{
    protected $fillable = [
        'booking_id',
        'preview_gallery_id',
        'revision_number',
        'request_note',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'revision_number' => 'integer',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function previewGallery(): BelongsTo
    {
        return $this->belongsTo(PreviewGallery::class);
    }
}
