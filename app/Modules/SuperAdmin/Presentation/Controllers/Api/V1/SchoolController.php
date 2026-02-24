<?php

namespace App\Modules\SuperAdmin\Presentation\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Modules\SuperAdmin\Application\DTOs\StoreSchoolData;
use App\Modules\SuperAdmin\Application\Services\SchoolCreatorService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SchoolController extends Controller
{
    use ApiResponse;

    protected SchoolCreatorService $schoolCreator;

    public function __construct(SchoolCreatorService $schoolCreator)
    {
        $this->schoolCreator = $schoolCreator;
    }

    /**
     * Display a listing of the physical tenant schools.
     */
    public function index(Request $request): JsonResponse
    {
        // Add basic pagination
        $schools = School::with('tenant', 'plan')->paginate((int) $request->input('per_page', 15));

        return $this->successResponse(
            data: $schools,
            message: 'Schools fetched successfully.'
        );
    }

    /**
     * Provision a new tenant school.
     */
    public function store(Request $request): JsonResponse
    {
        // 1. Convert via strict DTO representation
        $dto = StoreSchoolData::fromRequest($request);

        // 2. Delegate to Application Layer Service
        $school = $this->schoolCreator->execute($dto);

        return $this->successResponse(
            data: $school->load('tenant', 'plan'),
            message: 'School tenant provisioned successfully.',
            code: 201
        );
    }

    /**
     * Display a specific school connection status.
     */
    public function show(string $id): JsonResponse
    {
        $school = School::with('tenant', 'plan')->findOrFail($id);

        return $this->successResponse(
            data: $school,
            message: 'School details retrieved successfully.'
        );
    }
}
