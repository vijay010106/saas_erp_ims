<?php

namespace App\Modules\Reports\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Reports\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    public function feeReport(Request $request)
    {
        $schoolId = Auth::user()->school_id;
        $data = $this->reportService->getFeeReport($schoolId);
        
        return view('modules.reports.fees.index', compact('data'));
    }

    public function attendanceReport(Request $request)
    {
        $schoolId = Auth::user()->school_id;
        $data = $this->reportService->getAttendanceReport($schoolId);
        
        return view('modules.reports.attendance.index', compact('data'));
    }

    public function resultReport(Request $request)
    {
        $schoolId = Auth::user()->school_id;
        $data = $this->reportService->getResultReport($schoolId);
        
        return view('modules.reports.results.index', compact('data'));
    }

    public function exportExcel(Request $request, string $type)
    {
        // Integration with Maatwebsite/Excel would go here
        // return Excel::download(new ReportExport($data), "report.xlsx");
        return response()->json(['message' => "Excel export for {$type} initiated."]);
    }

    public function exportPdf(Request $request, string $type)
    {
        // Integration with Barryvdh/DomPDF would go here
        // $pdf = Pdf::loadView("reports.{$type}.pdf", $data);
        // return $pdf->download("report.pdf");
        return response()->json(['message' => "PDF export for {$type} initiated."]);
    }
}
