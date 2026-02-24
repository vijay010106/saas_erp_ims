<?php

namespace App\Modules\Accounts\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreExpenseRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'account_head_id'  => 'required|uuid|exists:account_heads,id',
            'academic_year_id' => 'nullable|uuid|exists:academic_years,id',
            'date'             => 'required|date|before_or_equal:today',
            'amount'           => 'required|numeric|min:0.01|max:99999999.99',
            'gst_rate'         => 'nullable|numeric|min:0|max:28',
            'payment_mode'     => 'required|in:cash,cheque,online,upi,bank_transfer',
            'vendor_name'      => 'nullable|string|max:150',
            'invoice_number'   => 'nullable|string|max:100',
            'is_gst_eligible'  => 'nullable|boolean',
            'description'      => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'account_head_id.required' => 'Please select an account head.',
            'amount.min'               => 'Amount must be at least ₹0.01.',
            'date.before_or_equal'     => 'Expense date cannot be in the future.',
        ];
    }
}
