<?php

namespace App\Modules\Reporting\Presentation\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Modules\Reporting\Application\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    /**
     * Display a student's ID card for printing.
     */
    public function idCard(string $studentId)
    {
        $student = $this->reportService->getIDCardData($studentId);
        return view('modules.reporting.id_card', compact('student'));
    }

    /**
     * Display a student's Report Card for a specific exam.
     */
    public function reportCard(Request $request, string $studentId)
    {
        $examId = $request->query('exam_id');
        if (!$examId) {
            return redirect()->back()->with('error', 'Please select an exam.');
        }

        $data = $this->reportService->getReportCardData($studentId, $examId);
        return view('modules.reporting.report_card', $data);
    }
}
