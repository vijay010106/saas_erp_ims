<?php

namespace App\Modules\Fees\Services;

use App\Core\Services\BaseService;
use App\Modules\Fees\Repositories\PaymentRepository;
use App\Models\FeeAllocation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentService extends BaseService
{
    public function __construct(PaymentRepository $repository)
    {
        parent::__construct($repository);
    }

    /**
     * Collect fee payment for a student allocation.
     */
    public function collectFee(string $allocationId, array $data)
    {
        return DB::transaction(function () use ($allocationId, $data) {
            $allocation = FeeAllocation::findOrFail($allocationId);
            
            // Generate dynamic receipt number if not provided
            $receiptNumber = $data['receipt_number'] ?? 'REC-' . strtoupper(Str::random(8));

            $payment = $this->create([
                'fee_allocation_id' => $allocationId,
                'receipt_number' => $receiptNumber,
                'amount' => $data['amount'],
                'payment_mode' => $data['payment_mode'],
                'payment_date' => $data['payment_date'] ?? now(),
                'note' => $data['note'] ?? null,
            ]);

            // Update Allocation Status
            $allocation->paid_amount += $data['amount'];
            
            if ($allocation->balance <= 0) {
                $allocation->status = 'paid';
            } else {
                $allocation->status = 'partial';
            }
            
            $allocation->save();

            return $payment;
        });
    }
}
