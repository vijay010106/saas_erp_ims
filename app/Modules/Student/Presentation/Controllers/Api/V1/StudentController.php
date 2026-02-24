<?php

namespace App\Modules\Student\Presentation\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Modules\Student\Application\Services\StudentService;
use App\Modules\Student\Application\DTOs\StoreStudentData;
use App\Modules\Student\Presentation\Resources\StudentResource;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class StudentController extends Controller
{
    use ApiResponse;

    protected StudentService $studentService;

    public function __construct(StudentService $studentService)
    {
        $this->studentService = $studentService;
    }

    /**
     * Display a listing of students scoped to the current tenant.
     */
    public function index(Request $request): JsonResponse
    {
        // In a real scenario, this would accept a FilterStudentData DTO
        $students = $this->studentService->getAll();
        
        return $this->successResponse(
            data: StudentResource::collection($students),
            message: 'Students fetched successfully.'
        );
    }

    /**
     * Store a newly created student.
     */
    public function store(Request $request): JsonResponse
    {
        // Convert raw request directly to strictly typed DTO
        $data = StoreStudentData::from($request->all());

        // Any complex logic (like checking class capacity) happens in the Service
        $student = $this->studentService->create($data->toArray());

        return $this->successResponse(
            data: StudentResource::make($student),
            message: 'Student admitted successfully.',
            code: 201
        );
    }

    /**
     * Display the specified student.
     */
    public function show(string $id): JsonResponse
    {
        $student = $this->studentService->getById($id);

        if (!$student) {
            return $this->errorResponse('Student not found.', [], 404, 'NOT_FOUND');
        }

        return $this->successResponse(
            data: StudentResource::make($student->load(['class', 'section'])),
            message: 'Student profile fetched successfully.'
        );
    }

    /**
     * Update the specified student.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $data = StoreStudentData::from($request->all());

        if (!$this->studentService->getById($id)) {
            return $this->errorResponse('Student not found.', [], 404, 'NOT_FOUND');
        }

        $this->studentService->update($id, $data->toArray());

        return $this->successResponse(
            data: null,
            message: 'Student information updated successfully.'
        );
    }

    /**
     * Remove the specified student.
     */
    public function destroy(string $id): JsonResponse
    {
        if (!$this->studentService->getById($id)) {
            return $this->errorResponse('Student not found.', [], 404, 'NOT_FOUND');
        }

        $this->studentService->delete($id);

        return $this->successResponse(
            data: null,
            message: 'Student record deleted successfully.'
        );
    }
}
