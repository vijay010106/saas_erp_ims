<?php

namespace App\Modules\Accounts\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Academics\Domain\Models\AcademicYear;
use App\Modules\Accounts\Domain\Models\AccountHead;
use App\Modules\Accounts\Domain\Models\Budget;
use App\Modules\Accounts\Repositories\AccountHeadRepository;
use App\Modules\Accounts\Repositories\ExpenseRepository;
use App\Modules\Accounts\Repositories\IncomeRepository;
use App\Modules\Accounts\Repositories\LedgerRepository;
use App\Modules\Accounts\Requests\StoreAccountHeadRequest;
use App\Modules\Accounts\Requests\StoreBudgetRequest;
use App\Modules\Accounts\Requests\StoreExpenseRequest;
use App\Modules\Accounts\Requests\StoreIncomeRequest;
use App\Modules\Accounts\Services\AccountsService;
use App\Modules\Accounts\Services\BalanceSheetService;
use App\Modules\Accounts\Services\GstReportService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountsController extends Controller
{
    public function __construct(
        private AccountsService      $accountsService,
        private AccountHeadRepository $headRepo,
        private IncomeRepository     $incomeRepo,
        private ExpenseRepository    $expenseRepo,
        private LedgerRepository     $ledgerRepo,
        private GstReportService     $gstService,
        private BalanceSheetService  $balanceSheetService,
    ) {}

    // ─── DASHBOARD ────────────────────────────────────────────────────────────

    public function dashboard(): View
    {
        $data         = $this->accountsService->getDashboardData();
        $recentIncome = \App\Modules\Accounts\Domain\Models\IncomeRecord::with('accountHead')
            ->orderByDesc('date')->limit(5)->get();
        $recentExpense = \App\Modules\Accounts\Domain\Models\ExpenseRecord::with('accountHead')
            ->orderByDesc('date')->limit(5)->get();

        return view('modules.accounts.dashboard', array_merge($data, compact('recentIncome', 'recentExpense')));
    }

    // ─── CHART OF ACCOUNTS ─────────────────────────────────────────────────────

    public function heads(Request $request): View
    {
        $heads    = $this->headRepo->getAll(['active' => false]);
        $headsByType = $heads->groupBy('type');
        return view('modules.accounts.heads.index', compact('heads', 'headsByType'));
    }

    public function storeHead(StoreAccountHeadRequest $request): RedirectResponse
    {
        $data              = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);
        $this->headRepo->create($data);
        return back()->with('success', 'Account head created successfully.');
    }

    public function updateHead(StoreAccountHeadRequest $request, string $id): RedirectResponse
    {
        $head = $this->headRepo->findById($id);
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);
        $this->headRepo->update($head, $data);
        return back()->with('success', 'Account head updated.');
    }

    public function destroyHead(string $id): RedirectResponse
    {
        $head = $this->headRepo->findById($id);
        if ($this->headRepo->hasTransactions($head)) {
            return back()->with('error', 'Cannot delete: this account head has existing transactions.');
        }
        $this->headRepo->delete($head);
        return back()->with('success', 'Account head deleted.');
    }

    // ─── INCOME ───────────────────────────────────────────────────────────────

    public function income(Request $request): View
    {
        $filters        = $request->only(['from', 'to', 'account_head_id', 'payment_mode', 'search']);
        $incomes        = $this->incomeRepo->paginate($filters, 20);
        $incomeHeads    = $this->headRepo->getIncomeHeads();
        $academicYears  = AcademicYear::orderByDesc('is_active')->get();

        // Summary for current filters
        $allForSummary  = $this->incomeRepo->getAll($filters);
        $summary = [
            'total'      => round($allForSummary->sum('amount'), 2),
            'gst'        => round($allForSummary->sum('gst_amount'), 2),
            'count'      => $allForSummary->count(),
        ];

        return view('modules.accounts.income.index', compact('incomes', 'incomeHeads', 'academicYears', 'filters', 'summary'));
    }

    public function storeIncome(StoreIncomeRequest $request): RedirectResponse
    {
        $this->accountsService->createIncome($request->validated());
        return back()->with('success', 'Income recorded successfully and posted to ledger.');
    }

    public function showIncome(string $id): View
    {
        $income = $this->incomeRepo->findById($id);
        return view('modules.accounts.income.show', compact('income'));
    }

    public function updateIncome(StoreIncomeRequest $request, string $id): RedirectResponse
    {
        $income = $this->incomeRepo->findById($id);
        $this->accountsService->updateIncome($income, $request->validated());
        return back()->with('success', 'Income record updated and ledger re-posted.');
    }

    public function destroyIncome(string $id): RedirectResponse
    {
        $income = $this->incomeRepo->findById($id);
        $this->accountsService->deleteIncome($income);
        return back()->with('success', 'Income record deleted and ledger reversed.');
    }

    // ─── EXPENSE ──────────────────────────────────────────────────────────────

    public function expense(Request $request): View
    {
        $filters        = $request->only(['from', 'to', 'account_head_id', 'payment_mode', 'search']);
        $expenses       = $this->expenseRepo->paginate($filters, 20);
        $expenseHeads   = $this->headRepo->getExpenseHeads();
        $academicYears  = AcademicYear::orderByDesc('is_active')->get();

        $allForSummary  = $this->expenseRepo->getAll($filters);
        $summary = [
            'total'  => round($allForSummary->sum('amount'), 2),
            'gst'    => round($allForSummary->sum('gst_amount'), 2),
            'count'  => $allForSummary->count(),
        ];

        return view('modules.accounts.expense.index', compact('expenses', 'expenseHeads', 'academicYears', 'filters', 'summary'));
    }

    public function storeExpense(StoreExpenseRequest $request): RedirectResponse
    {
        $this->accountsService->createExpense($request->validated());
        return back()->with('success', 'Expense recorded successfully and posted to ledger.');
    }

    public function showExpense(string $id): View
    {
        $expense = $this->expenseRepo->findById($id);
        return view('modules.accounts.expense.show', compact('expense'));
    }

    public function updateExpense(StoreExpenseRequest $request, string $id): RedirectResponse
    {
        $expense = $this->expenseRepo->findById($id);
        $this->accountsService->updateExpense($expense, $request->validated());
        return back()->with('success', 'Expense record updated and ledger re-posted.');
    }

    public function destroyExpense(string $id): RedirectResponse
    {
        $expense = $this->expenseRepo->findById($id);
        $this->accountsService->deleteExpense($expense);
        return back()->with('success', 'Expense record deleted and ledger reversed.');
    }

    // ─── LEDGER ───────────────────────────────────────────────────────────────

    public function ledger(Request $request): View
    {
        $from    = $request->from ?? now()->startOfMonth()->format('Y-m-d');
        $to      = $request->to   ?? now()->endOfMonth()->format('Y-m-d');
        $headId  = $request->account_head_id;

        $entries  = $this->ledgerRepo->paginate(
            array_filter(['from' => $from, 'to' => $to, 'account_head_id' => $headId]),
            30
        );
        $allHeads  = AccountHead::active()->orderBy('code')->get();

        // Running totals
        $allEntries = $this->ledgerRepo->getByDateRange($from, $to, $headId);
        $totals = [
            'total_debit'  => round($allEntries->sum('debit'), 2),
            'total_credit' => round($allEntries->sum('credit'), 2),
            'net'          => round($allEntries->sum('credit') - $allEntries->sum('debit'), 2),
        ];

        return view('modules.accounts.ledger.index', compact('entries', 'allHeads', 'from', 'to', 'headId', 'totals'));
    }

    // ─── BUDGET ───────────────────────────────────────────────────────────────

    public function budget(Request $request): View
    {
        $academicYears  = AcademicYear::orderByDesc('is_active')->get();
        $yearId         = $request->academic_year_id ?? $academicYears->where('is_active', true)->first()?->id;

        $budgets        = Budget::with('accountHead', 'academicYear')
            ->when($yearId, fn($q) => $q->where('academic_year_id', $yearId))
            ->get();

        $heads          = AccountHead::active()->orderBy('type')->orderBy('code')->get();

        // Enrich with actual spend/income
        $from = null; $to = null;
        if ($yearId) {
            $year = AcademicYear::find($yearId);
            if ($year) {
                $from = $year->start_date ?? now()->startOfYear()->format('Y-m-d');
                $to   = $year->end_date   ?? now()->endOfYear()->format('Y-m-d');
            }
        }

        $budgetsWithActual = $budgets->map(function ($budget) use ($from, $to) {
            $head = $budget->accountHead;
            if (!$head || !$from) {
                $actual = 0;
            } elseif ($head->type === 'income') {
                $actual = $head->incomeRecords()->whereBetween('date', [$from, $to])->sum('amount');
            } else {
                $actual = $head->expenseRecords()->whereBetween('date', [$from, $to])->sum('amount');
            }
            $budget->actual          = round((float)$actual, 2);
            $budget->variance        = round((float)$budget->amount - $actual, 2);
            $budget->usage_percent   = $budget->amount > 0 ? round($actual / $budget->amount * 100, 1) : 0;
            return $budget;
        });

        return view('modules.accounts.budget.index',
            compact('budgetsWithActual', 'heads', 'academicYears', 'yearId'));
    }

    public function storeBudget(StoreBudgetRequest $request): RedirectResponse
    {
        $this->accountsService->saveBudget($request->validated());
        return back()->with('success', 'Budget saved successfully.');
    }

    public function updateBudget(StoreBudgetRequest $request, string $id): RedirectResponse
    {
        $budget = Budget::findOrFail($id);
        $budget->update($request->validated());
        return back()->with('success', 'Budget updated.');
    }

    public function destroyBudget(string $id): RedirectResponse
    {
        Budget::findOrFail($id)->delete();
        return back()->with('success', 'Budget deleted.');
    }

    // ─── GST REPORT ───────────────────────────────────────────────────────────

    public function gstReport(Request $request): View
    {
        $from = $request->from ?? now()->startOfMonth()->format('Y-m-d');
        $to   = $request->to   ?? now()->endOfMonth()->format('Y-m-d');

        $gstData = $this->gstService->getSummary($from, $to);
        $gstr1   = $this->gstService->getGstr1($from, $to);
        $gstr2   = $this->gstService->getGstr2($from, $to);

        return view('modules.accounts.gst.index', compact('gstData', 'gstr1', 'gstr2', 'from', 'to'));
    }

    // ─── BALANCE SHEET ────────────────────────────────────────────────────────

    public function balanceSheet(Request $request): View
    {
        $academicYears  = AcademicYear::orderByDesc('is_active')->get();
        $yearId         = $request->academic_year_id ?? $academicYears->where('is_active', true)->first()?->id;

        $from = $request->from ?? now()->startOfYear()->format('Y-m-d');
        $to   = $request->to   ?? now()->endOfYear()->format('Y-m-d');

        // Use academic year dates if provided
        if ($yearId && !$request->has('from')) {
            $year = AcademicYear::find($yearId);
            if ($year) {
                $from = $year->start_date ?? $from;
                $to   = $year->end_date   ?? $to;
            }
        }

        $balanceSheet = $this->balanceSheetService->generate($from, $to);

        return view('modules.accounts.balance_sheet.index',
            compact('balanceSheet', 'academicYears', 'yearId', 'from', 'to'));
    }
}
