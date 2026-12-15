<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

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
            'session_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'bail', 'after:start_time'],
            'location' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'session_date.after_or_equal' => 'Tanggal sesi tidak boleh sebelum hari ini.',
            'end_time.after' => 'Waktu selesai harus lebih dari waktu mulai.',
        ];
    }
}
