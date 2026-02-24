<?php

namespace App\Modules\Accounts\Services;

use App\Modules\Accounts\Repositories\AccountsReportRepository;
use Carbon\Carbon;

class GstReportService
{
    public function __construct(private AccountsReportRepository $reportRepo) {}

    /**
     * Full GST summary: output tax (income), input tax (ITC eligible expenses), net payable.
     */
    public function getSummary(string $from, string $to): array
    {
        $outputRows = $this->reportRepo->getOutputTax($from, $to);
        $inputRows  = $this->reportRepo->getInputTax($from, $to);

        $totalOutput     = $outputRows->sum('gst_amount');
        $totalInput      = $inputRows->sum('gst_amount');
        $netGstPayable   = max(0, $totalOutput - $totalInput);

        return [
            'period'           => [
                'from'  => Carbon::parse($from)->format('d M Y'),
                'to'    => Carbon::parse($to)->format('d M Y'),
            ],
            'output_tax' => [
                'rows'  => $outputRows,
                'total' => round($totalOutput, 2),
            ],
            'input_tax' => [
                'rows'  => $inputRows,
                'total' => round($totalInput, 2),
            ],
            'net_gst_payable'        => round($netGstPayable, 2),
            'net_gst_refundable'     => $totalInput > $totalOutput ? round($totalInput - $totalOutput, 2) : 0,
        ];
    }

    /**
     * GSTR-1: Output tax details (income with GST).
     */
    public function getGstr1(string $from, string $to): array
    {
        $rows  = $this->reportRepo->getOutputTax($from, $to);
        return [
            'rows'  => $rows,
            'total_taxable' => round($rows->sum('taxable_amount'), 2),
            'total_gst'     => round($rows->sum('gst_amount'), 2),
        ];
    }

    /**
     * GSTR-2: Input tax credits (eligible expenses).
     */
    public function getGstr2(string $from, string $to): array
    {
        $rows  = $this->reportRepo->getInputTax($from, $to);
        return [
            'rows'  => $rows,
            'total_taxable' => round($rows->sum('taxable_amount'), 2),
            'total_itc'     => round($rows->sum('gst_amount'), 2),
        ];
    }
}
