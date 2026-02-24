<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SchoolResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tenant_id' => $this->tenant_id,
            'name' => $this->name,
            'slug' => $this->slug,
            'board' => $this->board,
            'udise_code' => $this->udise_code,
            'gst_number' => $this->gst_number,
            'logo' => $this->logo,
            'status' => $this->status,
            'address' => $this->address,
            'contact_info' => $this->contact_info,
            'plan' => new PlanResource($this->whenLoaded('plan')),
            'subscription_end_date' => $this->subscription_end_date?->format('Y-m-d H:i:s'),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
