<?php

namespace App\Modules\SuperAdmin\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSchoolRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $schoolId = $this->route('school'); // Assuming route parameter is 'school'

        return [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:schools,slug,' . $schoolId . ',id',
            'board' => 'nullable|string|in:CBSE,ICSE,State Board',
            'udise_code' => 'nullable|string|max:255|unique:schools,udise_code,' . $schoolId . ',id',
            'gst_number' => 'nullable|string|max:255',
            'logo' => 'nullable|image|max:2048', // 2MB max
            'address' => 'nullable|array',
            'contact_info' => 'nullable|array',
            'status' => 'required|in:active,suspended,trial,expired,blacklisted',
            'plan_id' => 'nullable|exists:plans,id',
            
            // Note: Admin password reset might be a separate action, so it's not strictly required on an update
        ];
    }
}
