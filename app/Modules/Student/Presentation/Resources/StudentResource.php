<?php

namespace App\Modules\Student\Presentation\Resources;

use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;

class StudentResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'school_id' => $this->school_id,
            'admission_no' => $this->admission_no,
            'roll_no' => $this->roll_no,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'full_name' => trim("{$this->first_name} {$this->last_name}"),
            'gender' => $this->gender,
            'date_of_birth' => $this->date_of_birth?->format('Y-m-d'),
            'joining_date' => $this->joining_date?->format('Y-m-d'),
            'mobile_number' => $this->mobile_number,
            'email' => $this->email,
            'blood_group' => $this->blood_group,
            'status' => $this->status,
            'class' => $this->whenLoaded('class', function() {
                return [
                    'id' => $this->class->id,
                    'name' => $this->class->name,
                ];
            }),
            'section' => $this->whenLoaded('section', function() {
                return [
                    'id' => $this->section->id,
                    'name' => $this->section->name,
                ];
            }),
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
        ];
    }
}
