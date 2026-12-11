<?php

namespace App\Http\Requests;

use App\Models\Revision;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRevisionStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $revision = $this->route('revision');
        $nextStatus = $revision instanceof Revision
            ? match ($revision->status) {
                'requested' => 'in_progress',
                'in_progress' => 'done',
                default => null,
            }
        : null;

        return [
            'status' => ['required', Rule::in($nextStatus ? [$nextStatus] : [])],
        ];
    }

    public function messages(): array
    {
        return [
            'status.in' => 'Status revisi hanya dapat dilanjutkan dari diminta ke dikerjakan, lalu selesai.',
        ];
    }
}
