<?php

namespace App\Http\Requests;

use App\Models\Booking;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_name' => ['required', 'string', 'max:255'],
            'client_phone' => ['required', 'string', 'max:255'],
            'media_package_id' => ['required', 'integer', 'exists:media_packages,id'],
            'photographer_id' => ['required', 'integer', 'exists:photographers,id'],
            'session_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'location' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $hasConflict = Booking::query()
                ->where('photographer_id', $this->integer('photographer_id'))
                ->whereDate('session_date', $this->input('session_date'))
                ->where('status', '!=', 'cancelled')
                ->where('start_time', '<', $this->input('end_time'))
                ->where('end_time', '>', $this->input('start_time'))
                ->exists();

            if ($hasConflict) {
                $validator->errors()->add(
                    'start_time',
                    'Jadwal fotografer berbenturan dengan pemesanan lain pada tanggal dan waktu tersebut.'
                );
            }
        });
    }
}
