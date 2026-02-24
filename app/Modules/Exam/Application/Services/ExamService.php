<?php

namespace App\Modules\Exam\Application\Services;

use App\Modules\Exam\Domain\Models\Exam;
use App\Modules\Exam\Domain\Models\ExamSchedule;
use App\Modules\Exam\Domain\Models\ExamMark;
use App\Modules\Exam\Domain\Models\GradingScale;

class ExamService
{
    public function getActiveExams()
    {
        return Exam::where('status', '!=', 'completed')->get();
    }

    public function getGradingScale()
    {
        return GradingScale::orderBy('min_percentage', 'desc')->get();
    }

    public function calculateGrade(float $percentage)
    {
        return GradingScale::where('min_percentage', '<=', $percentage)
            ->where('max_percentage', '>=', $percentage)
            ->first();
    }

    public function enterMarks(array $marksData)
    {
        foreach ($marksData as $mark) {
            ExamMark::updateOrCreate(
                [
                    'exam_schedule_id' => $mark['exam_schedule_id'],
                    'student_id' => $mark['student_id'],
                ],
                [
                    'school_id' => session('school_id'),
                    'marks_obtained' => $mark['marks_obtained'],
                    'is_absent' => $mark['is_absent'] ?? false,
                    'remarks' => $mark['remarks'] ?? null,
                ]
            );
        }
    }
}
