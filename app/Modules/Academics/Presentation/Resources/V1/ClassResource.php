<?php

namespace App\Modules\Academics\Presentation\Resources\V1;

use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;

class ClassResource extends BaseResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'numeric_value' => $this->numeric_value,
            'sections' => SectionResource::collection($this->whenLoaded('sections')),
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
