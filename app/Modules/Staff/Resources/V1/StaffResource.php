<?php

namespace App\Modules\Staff\Resources\V1;

use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;

class StaffResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'full_name' => "{$this->first_name} {$this->last_name}",
            'email' => $this->email,
            'phone' => $this->phone,
            'employment_details' => [
                'joining_date' => $this->joining_date?->format('Y-m-d'),
                'basic_salary' => $this->basic_salary,
                'status' => $this->status ?? 'active',
            ],
            'personal_details' => [
                'gender' => $this->gender,
                'date_of_birth' => $this->date_of_birth?->format('Y-m-d'),
                'qualification' => $this->qualification,
                'address' => $this->address,
            ],
            'role' => $this->whenLoaded('roles', function() {
                return $this->roles->first()?->name;
            }),
            'department' => $this->whenLoaded('department', function() {
                return [
                    'id' => $this->department->id,
                    'name' => $this->department->name,
                ];
            }),
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
