<?php

namespace App\Http\Requests;

use App\Models\Photographer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PhotographerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $photographer = $this->route('photographer');
        $legacySpecialty = $photographer instanceof Photographer ? $photographer->specialty : null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'specialty' => [
                'required',
                Rule::in(array_filter(['wedding', 'produk', 'video', $legacySpecialty])),
            ],
            'phone' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('photographers', 'email')->ignore(
                    $photographer instanceof Photographer ? $photographer->id : null
                ),
            ],
            'status' => ['required', Rule::in(['available', 'busy'])],
        ];
    }
}
