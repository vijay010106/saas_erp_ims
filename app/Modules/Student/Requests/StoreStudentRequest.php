<?php

namespace App\Modules\Student\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'admission_number' => 'required|string|unique:students,admission_number,' . ($this->student ?? 'NULL') . ',id',
            'roll_number' => 'nullable|string',
            'gender' => 'required|in:male,female,other',
            'dob' => 'required|date',
            'religion' => 'nullable|string|max:50',
            'category' => 'nullable|string|in:GEN,OBC,SC,ST,Other',
            'blood_group' => 'nullable|string|max:10',
            'adhaar_no' => 'nullable|string|max:20',
            'emergency_contact' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'admission_date' => 'required|date',
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'parent_id' => 'nullable|exists:parents,id',
            'father_name' => 'required_without:parent_id|nullable|string|max:255',
            'father_phone' => 'required_without:parent_id|nullable|string|max:20',
            'mother_name' => 'nullable|string|max:255',
            'mother_phone' => 'nullable|string|max:20',
            'student_photo' => 'nullable|image|max:2048',
        ];
    }
}
