<?php

namespace App\Modules\Fees\Repositories;

use App\Core\Repositories\BaseRepository;
use App\Models\FeeMaster;

class FeeRepository extends BaseRepository
{
    public function __construct(FeeMaster $model)
    {
        parent::__construct($model);
    }

    public function getAllAllocations()
    {
        return \App\Models\FeeAllocation::with(['student', 'feeMaster.feeType'])->get();
    }

    public function getStudentAllocations(string $studentId)
    {
        return \App\Models\FeeAllocation::where('student_id', $studentId)
            ->with(['feeMaster.feeType', 'feeMaster.feeGroup'])
            ->get();
    }
}
