<?php

namespace App\Modules\School\Controllers;

use App\Http\Controllers\Api\BaseController;
use App\Modules\School\Services\SchoolService;
use Illuminate\Http\JsonResponse;

class SchoolController extends BaseController
{
    protected SchoolService $schoolService;

    public function __construct(SchoolService $schoolService)
    {
        $this->schoolService = $schoolService;
    }

    public function index(): JsonResponse
    {
        $schools = $this->schoolService->getAll();
        return $this->successResponse($schools, 'Schools retrieved successfully');
    }
}
