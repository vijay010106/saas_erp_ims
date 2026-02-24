<?php

namespace App\Modules\SuperAdmin\Resources\V1;

use App\Http\Resources\BaseResource;
use Illuminate\Http\Request;

class SchoolResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'website' => $this->website,
            'logo_url' => $this->logo ? asset('storage/' . $this->logo) : null,
            'status' => $this->status,
            'subscription' => [
                'plan_id' => $this->plan_id,
                'status' => $this->subscription_status,
                'ends_at' => $this->subscription_ends_at?->format('Y-m-d'),
                'is_active' => $this->subscription_status === 'active' && 
                               (!$this->subscription_ends_at || $this->subscription_ends_at->isFuture())
            ],
            'plan' => $this->whenLoaded('plan', function() {
                return [
                    'id' => $this->plan->id,
                    'name' => $this->plan->name,
                    'price' => $this->plan->price,
                ];
            }),
            'admin' => $this->whenLoaded('admin', function() {
                return [
                    'id' => $this->admin->id,
                    'name' => $this->admin->name,
                    'email' => $this->admin->email,
                ];
            }),
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
