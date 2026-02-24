<?php

namespace App\Modules\Accounts\Repositories;

use App\Modules\Accounts\Domain\Models\IncomeRecord;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class IncomeRepository
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return IncomeRecord::with(['accountHead', 'academicYear', 'createdBy'])
            ->when(isset($filters['from'], $filters['to']),
                fn($q) => $q->whereBetween('date', [$filters['from'], $filters['to']]))
            ->when(isset($filters['account_head_id']),
                fn($q) => $q->where('account_head_id', $filters['account_head_id']))
            ->when(isset($filters['payment_mode']),
                fn($q) => $q->where('payment_mode', $filters['payment_mode']))
            ->when(isset($filters['search']),
                fn($q) => $q->where(function ($sq) use ($filters) {
                    $sq->where('payer_name', 'like', "%{$filters['search']}%")
                       ->orWhere('receipt_no', 'like', "%{$filters['search']}%")
                       ->orWhere('description', 'like', "%{$filters['search']}%");
                }))
            ->orderByDesc('date')
            ->paginate($perPage);
    }

    public function getAll(array $filters = []): Collection
    {
        return IncomeRecord::with('accountHead')
            ->when(isset($filters['from'], $filters['to']),
                fn($q) => $q->whereBetween('date', [$filters['from'], $filters['to']]))
            ->orderByDesc('date')
            ->get();
    }

    public function findById(string $id): IncomeRecord
    {
        return IncomeRecord::with(['accountHead', 'academicYear'])->findOrFail($id);
    }

    public function create(array $data): IncomeRecord
    {
        return IncomeRecord::create($data);
    }

    public function update(IncomeRecord $income, array $data): IncomeRecord
    {
        $income->update($data);
        return $income->fresh();
    }

    public function delete(IncomeRecord $income): void
    {
        $income->delete();
    }

    /**
     * Monthly income totals for chart (last N months).
     */
    public function getMonthlyTotals(int $months = 12): Collection
    {
        return IncomeRecord::select(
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

    /**
     * Total income in a date range for dashboard widgets.
     */
    public function totalInDateRange(string $from, string $to): float
    {
        return (float) IncomeRecord::whereBetween('date', [$from, $to])->sum('amount');
    }
}
