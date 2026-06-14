<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateComplaintUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'updated_by' => ['required', 'integer', 'exists:users,id'],
            'status' => [
                'required',
                'string',
                Rule::in(['pending', 'verified', 'assigned', 'in_progress', 'completed', 'reopened', 'closed', 'rejected']),
            ],
            'note' => ['required', 'string'],
            'photo' => ['nullable', 'string'],
        ];
    }
}
