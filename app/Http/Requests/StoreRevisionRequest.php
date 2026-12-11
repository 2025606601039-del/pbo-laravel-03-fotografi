<?php

namespace App\Http\Requests;

use App\Models\Booking;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreRevisionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'preview_gallery_id' => ['nullable', 'integer', 'exists:preview_galleries,id'],
            'request_note' => ['required', 'string'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $galleryId = $this->input('preview_gallery_id');
            $booking = $this->route('booking');

            if (
                $galleryId
                && $booking instanceof Booking
                && ! $booking->previewGalleries()->whereKey($galleryId)->exists()
            ) {
                $validator->errors()->add(
                    'preview_gallery_id',
                    'Galeri yang dipilih bukan milik pemesanan ini.'
                );
            }
        });
    }
}
