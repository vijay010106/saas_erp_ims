<?php

namespace App\Modules\Student\Infrastructure\Repositories;

use App\Core\Repositories\BaseRepository;
use App\Models\Student;

class StudentRepository extends BaseRepository
{
    public function __construct(Student $model)
    {
        parent::__construct($model);
    }

    public function findByAdmissionNumber(string $admissionNumber)
    {
        return $this->model->where('admission_number', $admissionNumber)->first();
    }
}
