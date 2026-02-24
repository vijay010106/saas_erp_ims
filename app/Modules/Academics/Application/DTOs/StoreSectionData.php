<?php

namespace App\Modules\Academics\Application\DTOs;

use Spatie\LaravelData\Data;

class StoreSectionData extends Data
{
    public function __construct(
        public string $name,
        public int $class_id,
        public int $capacity
    ) {}
}
