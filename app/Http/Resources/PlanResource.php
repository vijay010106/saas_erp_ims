<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PlanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'price' => $this->price,
            'duration_type' => $this->duration_type,
            'student_limit' => $this->student_limit,
            'teacher_limit' => $this->teacher_limit,
            'storage_limit' => $this->storage_limit,
            'sms_credits' => $this->sms_credits,
            'features' => $this->features,
            'status' => $this->status,
        ];
    }
}
