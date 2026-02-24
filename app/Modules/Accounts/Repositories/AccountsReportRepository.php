<?php

namespace App\Modules\Accounts\Repositories;

use App\Modules\Accounts\Domain\Models\Budget;
use App\Modules\Accounts\Domain\Models\ExpenseRecord;
use App\Modules\Accounts\Domain\Models\IncomeRecord;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class AccountsReportRepository
{
    // ─── GST Data ─────────────────────────────────────────────────────────────

    /**
     * Output Tax: GST collected on income.
     */
    public function getOutputTax(string $from, string $to): Collection
    {
        return IncomeRecord::with('accountHead')
            ->whereBetween('date', [$from, $to])
            ->where('gst_rate', '>', 0)
            ->select(
                'account_head_id',
                DB::raw('SUM(amount) as taxable_amount'),
                DB::raw('SUM(gst_amount) as gst_amount'),
                DB::raw('AVG(gst_rate) as gst_rate'),
                DB::raw('COUNT(*) as txn_count')
            )
            ->groupBy('account_head_id')
            ->get();
    }

    /**
     * Input Tax (ITC): GST paid on eligible expenses.
     */
    public function getInputTax(string $from, string $to): Collection
    {
        return ExpenseRecord::with('accountHead')
            ->whereBetween('date', [$from, $to])
            ->where('is_gst_eligible', true)
            ->where('gst_rate', '>', 0)
            ->select(
                'account_head_id',
                DB::raw('SUM(amount) as taxable_amount'),
                DB::raw('SUM(gst_amount) as gst_amount'),
                DB::raw('AVG(gst_rate) as gst_rate'),
                DB::raw('COUNT(*) as txn_count')
            )
            ->groupBy('account_head_id')
            ->get();
    }

    // ─── Balance Sheet Data ────────────────────────────────────────────────────

    /**
     * Income summary per head for a date range.
     */
    public function getIncomeSummary(string $from, string $to): Collection
    {
        return IncomeRecord::with('accountHead')
            ->whereBetween('date', [$from, $to])
            ->select(
                'account_head_id',
                DB::raw('SUM(amount) as total'),
                DB::raw('SUM(gst_amount) as gst_total')
            )
            ->groupBy('account_head_id')
            ->get();
    }

    /**
     * Expense summary per head for a date range.
     */
    public function getExpenseSummary(string $from, string $to): Collection
    {
        return ExpenseRecord::with('accountHead')
            ->whereBetween('date', [$from, $to])
            ->select(
                'account_head_id',
                DB::raw('SUM(amount) as total'),
                DB::raw('SUM(gst_amount) as gst_total')
            )
            ->groupBy('account_head_id')
            ->get();
    }

    // ─── Budget vs Actual ─────────────────────────────────────────────────────

    public function getBudgetActual(string $academicYearId): Collection
    {
        return Budget::with(['accountHead'])
            ->where('academic_year_id', $academicYearId)
            ->orderBy('account_head_id')
            ->get();
    }
}
