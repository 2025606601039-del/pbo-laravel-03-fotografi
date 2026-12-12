<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'payment_type' => ['required', Rule::in(['dp', 'pelunasan'])],
            'amount' => ['required', 'integer', 'min:1'],
            'payment_method' => ['required', Rule::in(['transfer', 'qris', 'cash'])],
            'reference_code' => ['nullable', 'string', 'max:255', 'unique:payments,reference_code'],
        ];
    }
}
