<?php

namespace App\Modules\SuperAdmin\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Handled by middleware
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration_type' => ['required', 'in:monthly,yearly'],
            'student_limit' => ['required', 'integer', 'min:0'],
            'teacher_limit' => ['required', 'integer', 'min:0'],
            'storage_limit' => ['required', 'integer', 'min:0'],
            'sms_credits' => ['required', 'integer', 'min:0'],
            'features' => ['nullable', 'array'],
            'status' => ['required', 'in:active,inactive'],
        ];
    }
}
