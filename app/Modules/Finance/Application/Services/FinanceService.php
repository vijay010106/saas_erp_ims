<?php

namespace App\Modules\Finance\Application\Services;

use App\Models\FeeMaster;
use App\Models\FeeAllocation;
use App\Models\FeePayment;
use App\Models\FeeType;
use Carbon\Carbon;

class FinanceService
{
    /**
     * Calculate net amount including GST and late fines for a specific allocation.
     */
    public function calculatePayableAmount(FeeAllocation $allocation): array
    {
        $master = $allocation->feeMaster;
        $type = $master->feeType;
        
        $baseAmount = $master->amount;
        $gstAmount = 0;
        $fineAmount = 0;

        // 1. GST Calculation
        if ($type->is_gst_applicable) {
            $gstAmount = ($baseAmount * $type->gst_percentage) / 100;
        }

        // 2. Fine Calculation
        if ($master->fine_type !== 'none' && Carbon::now()->gt($master->due_date->addDays($master->fine_grace_period))) {
            if ($master->fine_type === 'fixed') {
                $fineAmount = $master->fine_amount;
            } elseif ($master->fine_type === 'percentage') {
                $fineAmount = ($baseAmount * $master->fine_amount) / 100;
            }
        }

        $totalPayable = $baseAmount + $gstAmount + $fineAmount;

        return [
            'base_amount' => $baseAmount,
            'gst_amount' => $gstAmount,
            'fine_amount' => $fineAmount,
            'total_payable' => $totalPayable,
            'is_late' => $fineAmount > 0
        ];
    }

    /**
     * Get Fee Collection Analytics for Dashboard.
     */
    public function getCollectionStats(): array
    {
        $today = Carbon::today();
        $thisMonth = [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()];

        return [
            'today_collection' => FeePayment::whereDate('payment_date', $today)->sum('amount'),
            'month_collection' => FeePayment::whereBetween('payment_date', $thisMonth)->sum('amount'),
            'pending_fees' => FeeAllocation::where('status', 'Unpaid')->count(),
        ];
    }
}
