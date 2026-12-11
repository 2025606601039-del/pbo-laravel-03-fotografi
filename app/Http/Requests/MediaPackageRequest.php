<?php

namespace App\Http\Requests;

use App\Models\MediaPackage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MediaPackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $package = $this->route('package');

        return [
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('media_packages', 'code')->ignore(
                    $package instanceof MediaPackage ? $package->id : null
                ),
            ],
            'name' => ['required', 'string', 'max:255'],
            'package_type' => ['required', Rule::in(['wedding', 'product_shoot'])],
            'base_price' => ['required', 'integer', 'min:1'],
            'duration_hours' => ['required', 'integer', 'min:1'],
            'max_revisions' => ['required', 'integer', 'min:0'],
            'edited_photo_count' => ['required', 'integer', 'min:0'],
            'second_shooter' => ['sometimes', 'boolean'],
            'include_drone' => ['sometimes', 'boolean'],
            'sku_count' => ['required_if:package_type,product_shoot', 'nullable', 'integer', 'min:1'],
            'studio_lighting' => ['sometimes', 'boolean'],
        ];
    }
}
