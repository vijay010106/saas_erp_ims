<?php

namespace App\Modules\Academics\Application\DTOs;

use Spatie\LaravelData\Data;

class StoreClassData extends Data
{
    public function __construct(
        public string $name,
        public int $numeric_value
    ) {}
}
