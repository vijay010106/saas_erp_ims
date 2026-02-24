<?php

namespace App\Modules\Accounts\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAccountHeadRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $headId = $this->route('id') ?? null;

        return [
            'code'        => [
                'required', 'string', 'max:20',
                \Illuminate\Validation\Rule::unique('account_heads', 'code')
                    ->where('school_id', session('school_id'))
                    ->ignore($headId),
            ],
            'name'        => 'required|string|max:150',
            'type'        => 'required|in:income,expense,asset,liability,equity',
            'parent_id'   => 'nullable|uuid|exists:account_heads,id',
            'description' => 'nullable|string|max:500',
            'is_active'   => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'code.unique' => 'This account code already exists for your school.',
        ];
    }
}
