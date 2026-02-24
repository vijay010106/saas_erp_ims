<?php

namespace App\Modules\Accounts\Repositories;

use App\Modules\Accounts\Domain\Models\AccountHead;
use Illuminate\Database\Eloquent\Collection;

class AccountHeadRepository
{
    public function getAll(array $filters = []): Collection
    {
        return AccountHead::query()
            ->when(isset($filters['type']),   fn($q) => $q->where('type', $filters['type']))
            ->when(isset($filters['active']), fn($q) => $q->where('is_active', true))
            ->with('parent', 'children')
            ->orderBy('type')
            ->orderBy('code')
            ->get();
    }

    public function getByType(string $type): Collection
    {
        return AccountHead::active()->ofType($type)->orderBy('code')->get();
    }

    public function getIncomeHeads(): Collection
    {
        return AccountHead::active()->income()->orderBy('code')->get();
    }

    public function getExpenseHeads(): Collection
    {
        return AccountHead::active()->expense()->orderBy('code')->get();
    }

    public function findById(string $id): AccountHead
    {
        return AccountHead::findOrFail($id);
    }

    public function create(array $data): AccountHead
    {
        $data['school_id'] = session('school_id');
        return AccountHead::create($data);
    }

    public function update(AccountHead $head, array $data): AccountHead
    {
        $head->update($data);
        return $head->fresh();
    }

    public function delete(AccountHead $head): void
    {
        $head->delete();
    }

    /**
     * Check if any transactions exist for this head (prevent orphan deletion).
     */
    public function hasTransactions(AccountHead $head): bool
    {
        return $head->incomeRecords()->count() > 0
            || $head->expenseRecords()->count() > 0
            || $head->ledgerEntries()->count() > 0;
    }
}
