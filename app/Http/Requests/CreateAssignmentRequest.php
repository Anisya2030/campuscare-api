<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'complaint_id' => ['required', 'integer', 'exists:complaints,id'],
            'technician_id' => ['required', 'integer', 'exists:users,id'],
            'assigned_by' => ['required', 'integer', 'exists:users,id'],
            'assigned_at' => ['required', 'date'],
        ];
    }
}
