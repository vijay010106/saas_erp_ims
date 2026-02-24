<?php

namespace App\Modules\Accounts\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBudgetRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'account_head_id'  => 'required|uuid|exists:account_heads,id',
            'academic_year_id' => 'required|uuid|exists:academic_years,id',
            'amount'           => 'required|numeric|min:0|max:99999999.99',
            'notes'            => 'nullable|string|max:500',
        ];
    }
}
