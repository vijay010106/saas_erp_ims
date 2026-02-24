<?php

namespace App\Modules\Reporting\Application\Services;

use App\Models\Student;
use App\Modules\Exam\Domain\Models\Exam;
use App\Modules\Exam\Domain\Models\ExamMark;

class ReportService
{
    /**
     * Get data for Student ID Card.
     */
    public function getIDCardData(string $studentId)
    {
        return Student::with(['schoolClass', 'section', 'user'])->findOrFail($studentId);
    }

    /**
     * Get data for a student's Report Card for a specific exam.
     */
    public function getReportCardData(string $studentId, string $examId)
    {
        $student = Student::with(['schoolClass', 'section'])->findOrFail($studentId);
        $exam = Exam::findOrFail($examId);
        
        $marks = ExamMark::where('student_id', $studentId)
            ->whereHas('schedule', function($query) use ($examId) {
                $query->where('exam_id', $examId);
            })
            ->with(['schedule.subject'])
            ->get();

        return [
            'student' => $student,
            'exam' => $exam,
            'marks' => $marks
        ];
    }
}
