<?php

namespace App\Modules\Accounts\Repositories;

use App\Modules\Accounts\Domain\Models\LedgerEntry;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class LedgerRepository
{
    public function paginate(array $filters = [], int $perPage = 25): LengthAwarePaginator
    {
        return LedgerEntry::with(['accountHead'])
            ->when(isset($filters['from'], $filters['to']),
                fn($q) => $q->whereBetween('entry_date', [$filters['from'], $filters['to']]))
            ->when(isset($filters['account_head_id']),
                fn($q) => $q->where('account_head_id', $filters['account_head_id']))
            ->orderByDesc('entry_date')
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }

    public function getByDateRange(string $from, string $to, ?string $headId = null): Collection
    {
        return LedgerEntry::with('accountHead')
            ->whereBetween('entry_date', [$from, $to])
            ->when($headId, fn($q) => $q->where('account_head_id', $headId))
            ->orderBy('entry_date')
            ->get();
    }

    public function postEntry(array $data): LedgerEntry
    {
        $data['school_id'] = session('school_id');
        return LedgerEntry::create($data);
    }

    /**
     * Get total debit and credit for a specific head in a date range.
     */
    public function getHeadBalance(string $headId, ?string $from = null, ?string $to = null): array
    {
        $query = LedgerEntry::where('account_head_id', $headId);
        if ($from && $to) {
            $query->whereBetween('entry_date', [$from, $to]);
        }
        return [
            'total_debit'  => (float)$query->sum('debit'),
            'total_credit' => (float)$query->sum('credit'),
        ];
    }

    /**
     * Delete all ledger entries linked to a specific reference.
     */
    public function deleteByReference(string $type, string $id): void
    {
        LedgerEntry::where('reference_type', $type)
            ->where('reference_id', $id)
            ->delete();
    }
}
