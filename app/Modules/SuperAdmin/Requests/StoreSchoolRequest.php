<?php

namespace App\Modules\SuperAdmin\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSchoolRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:schools,slug',
            'board' => 'nullable|string|in:CBSE,ICSE,State Board',
            'udise_code' => 'nullable|string|max:255|unique:schools,udise_code',
            'gst_number' => 'nullable|string|max:255',
            'logo' => 'nullable|image|max:2048', // 2MB max
            'address' => 'nullable|array',
            'contact_info' => 'nullable|array',
            'status' => 'required|in:active,suspended,trial,expired,blacklisted',
            'plan_id' => 'nullable|exists:plans,id',
            
            // Admin User Details
            'admin_first_name' => 'required|string|max:255',
            'admin_last_name' => 'nullable|string|max:255',
            'admin_email' => 'required|email|unique:users,email',
            'admin_password' => 'required|string|min:8|confirmed',
        ];
    }
}
