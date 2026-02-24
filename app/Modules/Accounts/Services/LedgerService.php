<?php

namespace App\Modules\Accounts\Services;

use App\Modules\Accounts\Domain\Models\IncomeRecord;
use App\Modules\Accounts\Domain\Models\ExpenseRecord;
use App\Modules\Accounts\Repositories\IncomeRepository;
use App\Modules\Accounts\Repositories\ExpenseRepository;
use App\Modules\Accounts\Repositories\LedgerRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LedgerService
{
    public function __construct(private LedgerRepository $ledger) {}

    /**
     * Post a double-entry pair when income is recorded.
     * DEBIT: Cash/Bank  →  CREDIT: Income Head
     */
    public function postIncomeEntry(IncomeRecord $income): void
    {
        $journalNo = 'JNL-' . strtoupper(Str::random(8));

        // CREDIT Income Account Head
        $this->ledger->postEntry([
            'entry_date'      => $income->date->format('Y-m-d'),
            'journal_no'      => $journalNo,
            'account_head_id' => $income->account_head_id,
            'debit'           => 0,
            'credit'          => $income->amount,
            'narration'       => "Income: {$income->description} | Receipt #{$income->receipt_no}",
            'reference_type'  => IncomeRecord::class,
            'reference_id'    => $income->id,
        ]);
    }

    /**
     * Post double-entry when expense is recorded.
     * DEBIT: Expense Head  →  CREDIT: Cash/Bank
     */
    public function postExpenseEntry(ExpenseRecord $expense): void
    {
        $journalNo = 'JNL-' . strtoupper(Str::random(8));

        // DEBIT Expense Account Head
        $this->ledger->postEntry([
            'entry_date'      => $expense->date->format('Y-m-d'),
            'journal_no'      => $journalNo,
            'account_head_id' => $expense->account_head_id,
            'debit'           => $expense->amount,
            'credit'          => 0,
            'narration'       => "Expense: {$expense->description} | Voucher #{$expense->voucher_no}",
            'reference_type'  => ExpenseRecord::class,
            'reference_id'    => $expense->id,
        ]);
    }

    /**
     * Reverse ledger entries when a transaction is deleted.
     */
    public function reverseEntries(string $referenceType, string $referenceId): void
    {
        $this->ledger->deleteByReference($referenceType, $referenceId);
    }
}
