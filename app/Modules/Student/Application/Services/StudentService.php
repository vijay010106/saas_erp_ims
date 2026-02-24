<?php

namespace App\Modules\Student\Application\Services;

use App\Core\Services\BaseService;
use App\Modules\Student\Infrastructure\Repositories\StudentRepository;
use Illuminate\Support\Facades\DB;

class StudentService extends BaseService
{
    public function __construct(StudentRepository $repository)
    {
        parent::__construct($repository);
    }

    /**
     * Handle student admission with documents.
     */
    public function admitStudent(array $data, array $documents = [])
    {
        return DB::transaction(function () use ($data, $documents) {
            $student = $this->create($data);

            foreach ($documents as $doc) {
                $student->documents()->create($doc);
            }

            return $student;
        });
    }

    /**
     * Promote student to next class/section.
     */
    public function promoteStudent(string $studentId, array $promotionData)
    {
        return DB::transaction(function () use ($studentId, $promotionData) {
            $student = $this->getById($studentId);

            // Record promotion history
            $student->promotions()->create([
                'from_class_id' => $student->class_id,
                'to_class_id' => $promotionData['to_class_id'],
                'from_section_id' => $student->section_id,
                'to_section_id' => $promotionData['to_section_id'],
                'academic_year_id' => $promotionData['academic_year_id'],
                'promotion_date' => now(),
            ]);

            // Update student current class/section
            return $this->update($studentId, [
                'class_id' => $promotionData['to_class_id'],
                'section_id' => $promotionData['to_section_id'],
                'academic_year_id' => $promotionData['academic_year_id'],
            ]);
        });
    }
}
