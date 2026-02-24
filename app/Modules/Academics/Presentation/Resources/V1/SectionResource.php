<?php

namespace App\Modules\Academics\Presentation\Resources\V1;

use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;

class SectionResource extends BaseResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'class_id' => $this->class_id,
            'capacity' => $this->capacity,
            'student_count' => $this->whenCounted('students'),
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
