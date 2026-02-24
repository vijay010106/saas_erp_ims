<?php

namespace App\Modules\SuperAdmin\DTOs;

use Spatie\LaravelData\Data;

class StoreSchoolData extends Data
{
    public function __construct(
        public string $name,
        public string $email,
        public string $phone,
        public ?string $address,
        public ?string $website,
        public ?string $logo,
        public ?int $plan_id,
        public ?string $subscription_status = 'active',
        public ?string $subscription_ends_at
    ) {}
}
