<?php

namespace App\Modules\Fees\DTOs;

use Spatie\LaravelData\Data;

class FeePaymentData extends Data
{
    public function __construct(
        public int $student_id,
        public int $fee_allocation_id,
        public float $amount_paid,
        public string $payment_method, // cash, card, bank_transfer
        public string $payment_date,
        public ?string $transaction_id,
        public ?string $remarks
    ) {}
}
