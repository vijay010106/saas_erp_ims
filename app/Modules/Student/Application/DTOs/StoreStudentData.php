<?php

namespace App\Modules\Student\Application\DTOs;

use Spatie\LaravelData\Data;

class StoreStudentData extends Data
{
    public function __construct(
        public string $first_name,
        public string $last_name,
        public ?string $admission_no,
        public ?string $roll_no,
        public string $gender,
        public string $date_of_birth,
        public string $joining_date,
        public string $mobile_number,
        public ?string $email,
        public int $class_id,
        public int $section_id,
        public int $parent_id,
        public ?string $blood_group,
        public ?string $religion,
        public ?string $present_address,
        public ?string $permanent_address,
        public ?string $status = 'active'
    ) {}
}
