<?php

namespace App\Modules\Fees\Services;

use App\Core\Services\BaseService;
use App\Modules\Fees\Repositories\FeeRepository;
use App\Models\Student;
use App\Models\FeeAllocation;
use Illuminate\Support\Facades\DB;

class FeeService extends BaseService
{
    public function __construct(FeeRepository $repository)
    {
        parent::__construct($repository);
    }

    /**
     * Allocate fee to students by class/section.
     */
    public function allocateFee(string $feeMasterId, array $criteria)
    {
        return DB::transaction(function () use ($feeMasterId, $criteria) {
            $feeMaster = $this->getById($feeMasterId);
            
            $query = Student::where('status', 'active');
            
            if (!empty($criteria['class_id'])) {
                $query->where('class_id', $criteria['class_id']);
            }
            
            if (!empty($criteria['section_id'])) {
                $query->where('section_id', $criteria['section_id']);
            }
            
            $students = $query->get();
            $allocations = [];

            foreach ($students as $student) {
                $allocations[] = FeeAllocation::updateOrCreate([
                    'school_id' => $student->school_id,
                    'student_id' => $student->id,
                    'fee_master_id' => $feeMasterId,
                ], [
                    'amount' => $feeMaster->amount,
                    'status' => 'unpaid',
                ]);
            }

            return $allocations;
        });
    }
}
