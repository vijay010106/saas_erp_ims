<?php

namespace App\Modules\Accounts\Repositories;

use App\Modules\Accounts\Domain\Models\ExpenseRecord;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class ExpenseRepository
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return ExpenseRecord::with(['accountHead', 'academicYear', 'createdBy'])
            ->when(isset($filters['from'], $filters['to']),
                fn($q) => $q->whereBetween('date', [$filters['from'], $filters['to']]))
            ->when(isset($filters['account_head_id']),
                fn($q) => $q->where('account_head_id', $filters['account_head_id']))
            ->when(isset($filters['payment_mode']),
                fn($q) => $q->where('payment_mode', $filters['payment_mode']))
            ->when(isset($filters['search']),
                fn($q) => $q->where(function ($sq) use ($filters) {
                    $sq->where('vendor_name', 'like', "%{$filters['search']}%")
                       ->orWhere('voucher_no', 'like', "%{$filters['search']}%")
                       ->orWhere('invoice_number', 'like', "%{$filters['search']}%")
                       ->orWhere('description', 'like', "%{$filters['search']}%");
                }))
            ->orderByDesc('date')
            ->paginate($perPage);
    }

    public function getAll(array $filters = []): Collection
    {
        return ExpenseRecord::with('accountHead')
            ->when(isset($filters['from'], $filters['to']),
                fn($q) => $q->whereBetween('date', [$filters['from'], $filters['to']]))
            ->orderByDesc('date')
            ->get();
    }

    public function findById(string $id): ExpenseRecord
    {
        return ExpenseRecord::with(['accountHead', 'academicYear'])->findOrFail($id);
    }

    public function create(array $data): ExpenseRecord
    {
        return ExpenseRecord::create($data);
    }

    public function update(ExpenseRecord $expense, array $data): ExpenseRecord
    {
        $expense->update($data);
        return $expense->fresh();
    }

    public function delete(ExpenseRecord $expense): void
    {
        $expense->delete();
    }

    /**
     * Monthly expense totals for chart.
     */
    public function getMonthlyTotals(int $months = 12): Collection
    {
        return ExpenseRecord::select(
                DB::raw('YEAR(date) as year'),
                DB::raw('MONTH(date) as month'),
                DB::raw('SUM(amount) as total'),
                DB::raw('SUM(gst_amount) as gst')
            )
            ->where('date', '>=', now()->subMonths($months)->startOfMonth())
            ->groupBy('year', 'month')
            ->orderBy('year')->orderBy('month')
            ->get();
    }

    public function totalInDateRange(string $from, string $to): float
    {
        return (float) ExpenseRecord::whereBetween('date', [$from, $to])->sum('amount');
    }

    /**
     * Expense breakdown by account head (for balance sheet / pie chart).
     */
    public function getByHeadSummary(string $from, string $to): Collection
    {
        return ExpenseRecord::select('account_head_id', DB::raw('SUM(amount) as total'))
            ->with('accountHead:id,name,code')
            ->whereBetween('date', [$from, $to])
            ->groupBy('account_head_id')
            ->get();
    }
}
