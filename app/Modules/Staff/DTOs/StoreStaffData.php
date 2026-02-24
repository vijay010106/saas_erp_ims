<?php

namespace App\Modules\Staff\DTOs;

use Spatie\LaravelData\Data;

class StoreStaffData extends Data
{
    public function __construct(
        public string $first_name,
        public string $last_name,
        public string $email,
        public string $phone,
        public string $role_id, // Teacher, Accountant, Admin
        public string $department_id,
        public string $joining_date,
        public ?float $basic_salary,
        public ?string $qualification,
        public ?string $address,
        public ?string $gender,
        public ?string $date_of_birth
    ) {}
}
