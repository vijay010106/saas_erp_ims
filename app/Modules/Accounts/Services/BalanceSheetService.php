<?php

namespace App\Modules\Accounts\Services;

use App\Modules\Accounts\Repositories\AccountsReportRepository;
use Carbon\Carbon;

class BalanceSheetService
{
    public function __construct(private AccountsReportRepository $reportRepo) {}

    /**
     * Generate full balance sheet data for a given date range.
     *
     * @return array{
     *     period: array,
     *     income: array,
     *     expenses: array,
     *     net_profit: float,
     *     net_loss: float
     * }
     */
    public function generate(string $from, string $to): array
    {
        $incomeSummary  = $this->reportRepo->getIncomeSummary($from, $to);
        $expenseSummary = $this->reportRepo->getExpenseSummary($from, $to);

        $totalIncome   = round((float)$incomeSummary->sum('total'), 2);
        $totalExpenses = round((float)$expenseSummary->sum('total'), 2);
        $totalIncomeGst   = round((float)$incomeSummary->sum('gst_total'), 2);
        $totalExpenseGst  = round((float)$expenseSummary->sum('gst_total'), 2);

        $netProfit = $totalIncome > $totalExpenses ? round($totalIncome - $totalExpenses, 2) : 0;
        $netLoss   = $totalExpenses > $totalIncome  ? round($totalExpenses - $totalIncome, 2)  : 0;

        // Group income by head with percentage share
        $incomeRows = $incomeSummary->map(function ($row) use ($totalIncome) {
            return [
                'head'       => $row->accountHead?->name ?? 'Unknown',
                'code'       => $row->accountHead?->code ?? '-',
                'amount'     => round((float)$row->total, 2),
                'gst'        => round((float)$row->gst_total, 2),
                'percentage' => $totalIncome > 0 ? round($row->total / $totalIncome * 100, 1) : 0,
            ];
        })->sortByDesc('amount')->values();

        // Group expense by head with percentage share
        $expenseRows = $expenseSummary->map(function ($row) use ($totalExpenses) {
            return [
                'head'       => $row->accountHead?->name ?? 'Unknown',
                'code'       => $row->accountHead?->code ?? '-',
                'amount'     => round((float)$row->total, 2),
                'gst'        => round((float)$row->gst_total, 2),
                'percentage' => $totalExpenses > 0 ? round($row->total / $totalExpenses * 100, 1) : 0,
            ];
        })->sortByDesc('amount')->values();

        return [
            'period' => [
                'from'  => Carbon::parse($from)->format('d M Y'),
                'to'    => Carbon::parse($to)->format('d M Y'),
                'raw_from' => $from,
                'raw_to'   => $to,
            ],
            'income' => [
                'rows'      => $incomeRows,
                'total'     => $totalIncome,
                'total_gst' => $totalIncomeGst,
            ],
            'expenses' => [
                'rows'      => $expenseRows,
                'total'     => $totalExpenses,
                'total_gst' => $totalExpenseGst,
            ],
            'net_profit' => $netProfit,
            'net_loss'   => $netLoss,
            'is_profit'  => $totalIncome >= $totalExpenses,
        ];
    }
}
