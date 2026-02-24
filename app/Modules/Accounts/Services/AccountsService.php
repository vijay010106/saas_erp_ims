<?php

namespace App\Modules\Accounts\Services;

use App\Modules\Accounts\Domain\Models\Budget;
use App\Modules\Accounts\Repositories\AccountHeadRepository;
use App\Modules\Accounts\Repositories\IncomeRepository;
use App\Modules\Accounts\Repositories\ExpenseRepository;
use App\Modules\Accounts\Repositories\AccountsReportRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AccountsService
{
    public function __construct(
        private AccountHeadRepository    $headRepo,
        private IncomeRepository         $incomeRepo,
        private ExpenseRepository        $expenseRepo,
        private LedgerService            $ledgerService,
        private AccountsReportRepository $reportRepo,
    ) {}

    // ─── Receipt / Voucher Number Generators ──────────────────────────────────

    public function generateReceiptNo(): string
    {
        $prefix = 'RCV-' . date('Ym') . '-';
        $last   = \App\Modules\Accounts\Domain\Models\IncomeRecord::where('receipt_no', 'like', $prefix . '%')
            ->orderByDesc('receipt_no')->value('receipt_no');
        $seq = $last ? ((int)substr($last, -4) + 1) : 1;
        return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }

    public function generateVoucherNo(): string
    {
        $prefix = 'VCH-' . date('Ym') . '-';
        $last   = \App\Modules\Accounts\Domain\Models\ExpenseRecord::where('voucher_no', 'like', $prefix . '%')
            ->orderByDesc('voucher_no')->value('voucher_no');
        $seq = $last ? ((int)substr($last, -4) + 1) : 1;
        return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }

    // ─── Income ───────────────────────────────────────────────────────────────

    public function createIncome(array $data): \App\Modules\Accounts\Domain\Models\IncomeRecord
    {
        return DB::transaction(function () use ($data) {
            $gstAmount = round((float)($data['amount'] ?? 0) * (float)($data['gst_rate'] ?? 0) / 100, 2);

            $income = $this->incomeRepo->create([
                'school_id'        => session('school_id'),
                'account_head_id'  => $data['account_head_id'],
                'academic_year_id' => $data['academic_year_id'] ?? null,
                'receipt_no'       => $this->generateReceiptNo(),
                'date'             => $data['date'],
                'amount'           => $data['amount'],
                'gst_rate'         => $data['gst_rate'] ?? 0,
                'gst_amount'       => $gstAmount,
                'total_amount'     => round($data['amount'] + $gstAmount, 2),
                'payment_mode'     => $data['payment_mode'],
                'payer_name'       => $data['payer_name'] ?? null,
                'reference_number' => $data['reference_number'] ?? null,
                'description'      => $data['description'] ?? null,
                'created_by'       => auth()->id(),
            ]);

            // Post to ledger
            $this->ledgerService->postIncomeEntry($income);

            return $income;
        });
    }

    public function updateIncome(\App\Modules\Accounts\Domain\Models\IncomeRecord $income, array $data): \App\Modules\Accounts\Domain\Models\IncomeRecord
    {
        return DB::transaction(function () use ($income, $data) {
            // Reverse old ledger entries
            $this->ledgerService->reverseEntries(\App\Modules\Accounts\Domain\Models\IncomeRecord::class, $income->id);

            $gstAmount = round((float)$data['amount'] * (float)($data['gst_rate'] ?? 0) / 100, 2);

            $income = $this->incomeRepo->update($income, [
                'account_head_id'  => $data['account_head_id'],
                'academic_year_id' => $data['academic_year_id'] ?? null,
                'date'             => $data['date'],
                'amount'           => $data['amount'],
                'gst_rate'         => $data['gst_rate'] ?? 0,
                'gst_amount'       => $gstAmount,
                'total_amount'     => round($data['amount'] + $gstAmount, 2),
                'payment_mode'     => $data['payment_mode'],
                'payer_name'       => $data['payer_name'] ?? null,
                'reference_number' => $data['reference_number'] ?? null,
                'description'      => $data['description'] ?? null,
            ]);

            // Re-post to ledger
            $this->ledgerService->postIncomeEntry($income->fresh());

            return $income;
        });
    }

    public function deleteIncome(\App\Modules\Accounts\Domain\Models\IncomeRecord $income): void
    {
        DB::transaction(function () use ($income) {
            $this->ledgerService->reverseEntries(\App\Modules\Accounts\Domain\Models\IncomeRecord::class, $income->id);
            $this->incomeRepo->delete($income);
        });
    }

    // ─── Expense ──────────────────────────────────────────────────────────────

    public function createExpense(array $data): \App\Modules\Accounts\Domain\Models\ExpenseRecord
    {
        return DB::transaction(function () use ($data) {
            $gstAmount = round((float)($data['amount'] ?? 0) * (float)($data['gst_rate'] ?? 0) / 100, 2);

            $expense = $this->expenseRepo->create([
                'school_id'        => session('school_id'),
                'account_head_id'  => $data['account_head_id'],
                'academic_year_id' => $data['academic_year_id'] ?? null,
                'voucher_no'       => $this->generateVoucherNo(),
                'date'             => $data['date'],
                'amount'           => $data['amount'],
                'gst_rate'         => $data['gst_rate'] ?? 0,
                'gst_amount'       => $gstAmount,
                'total_amount'     => round($data['amount'] + $gstAmount, 2),
                'payment_mode'     => $data['payment_mode'],
                'vendor_name'      => $data['vendor_name'] ?? null,
                'invoice_number'   => $data['invoice_number'] ?? null,
                'is_gst_eligible'  => (bool)($data['is_gst_eligible'] ?? false),
                'description'      => $data['description'] ?? null,
                'created_by'       => auth()->id(),
            ]);

            // Post to ledger
            $this->ledgerService->postExpenseEntry($expense);

            return $expense;
        });
    }

    public function updateExpense(\App\Modules\Accounts\Domain\Models\ExpenseRecord $expense, array $data): \App\Modules\Accounts\Domain\Models\ExpenseRecord
    {
        return DB::transaction(function () use ($expense, $data) {
            $this->ledgerService->reverseEntries(\App\Modules\Accounts\Domain\Models\ExpenseRecord::class, $expense->id);

            $gstAmount = round((float)$data['amount'] * (float)($data['gst_rate'] ?? 0) / 100, 2);

            $expense = $this->expenseRepo->update($expense, [
                'account_head_id'  => $data['account_head_id'],
                'academic_year_id' => $data['academic_year_id'] ?? null,
                'date'             => $data['date'],
                'amount'           => $data['amount'],
                'gst_rate'         => $data['gst_rate'] ?? 0,
                'gst_amount'       => $gstAmount,
                'total_amount'     => round($data['amount'] + $gstAmount, 2),
                'payment_mode'     => $data['payment_mode'],
                'vendor_name'      => $data['vendor_name'] ?? null,
                'invoice_number'   => $data['invoice_number'] ?? null,
                'is_gst_eligible'  => (bool)($data['is_gst_eligible'] ?? false),
                'description'      => $data['description'] ?? null,
            ]);

            $this->ledgerService->postExpenseEntry($expense->fresh());
            return $expense;
        });
    }

    public function deleteExpense(\App\Modules\Accounts\Domain\Models\ExpenseRecord $expense): void
    {
        DB::transaction(function () use ($expense) {
            $this->ledgerService->reverseEntries(\App\Modules\Accounts\Domain\Models\ExpenseRecord::class, $expense->id);
            $this->expenseRepo->delete($expense);
        });
    }

    // ─── Budget ───────────────────────────────────────────────────────────────

    public function saveBudget(array $data): Budget
    {
        return Budget::updateOrCreate(
            [
                'school_id'        => session('school_id'),
                'account_head_id'  => $data['account_head_id'],
                'academic_year_id' => $data['academic_year_id'],
            ],
            [
                'amount' => $data['amount'],
                'notes'  => $data['notes'] ?? null,
            ]
        );
    }

    // ─── Dashboard Summary ────────────────────────────────────────────────────

    public function getDashboardData(): array
    {
        $monthStart = now()->startOfMonth()->format('Y-m-d');
        $monthEnd   = now()->endOfMonth()->format('Y-m-d');
        $yearStart  = now()->startOfYear()->format('Y-m-d');
        $yearEnd    = now()->endOfYear()->format('Y-m-d');
        $today      = today()->format('Y-m-d');

        $monthIncome  = $this->incomeRepo->totalInDateRange($monthStart, $monthEnd);
        $monthExpense = $this->expenseRepo->totalInDateRange($monthStart, $monthEnd);
        $yearIncome   = $this->incomeRepo->totalInDateRange($yearStart, $yearEnd);
        $yearExpense  = $this->expenseRepo->totalInDateRange($yearStart, $yearEnd);
        $todayIncome  = $this->incomeRepo->totalInDateRange($today, $today);
        $todayExpense = $this->expenseRepo->totalInDateRange($today, $today);

        // Monthly chart data (last 6 months)
        $incomeMonthly  = $this->incomeRepo->getMonthlyTotals(6);
        $expenseMonthly = $this->expenseRepo->getMonthlyTotals(6);

        return compact(
            'monthIncome', 'monthExpense', 'yearIncome', 'yearExpense',
            'todayIncome', 'todayExpense', 'incomeMonthly', 'expenseMonthly'
        );
    }
}
