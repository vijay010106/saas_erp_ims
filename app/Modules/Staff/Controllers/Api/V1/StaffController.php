<?php

namespace App\Modules\Staff\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Modules\Staff\DTOs\StoreStaffData;
use App\Modules\Staff\Resources\V1\StaffResource;
use App\Modules\Staff\Services\StaffService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class StaffController extends Controller
{
    use ApiResponse;

    protected StaffService $staffService;

    public function __construct(StaffService $staffService)
    {
        $this->staffService = $staffService;
    }

    /**
     * Display a listing of the staff members.
     */
    public function index(Request $request): JsonResponse
    {
        $staff = $this->staffService->getAll();

        return $this->successResponse(
            data: StaffResource::collection($staff),
            message: 'Staff fetched successfully.'
        );
    }

    /**
     * Store a newly created staff member.
     */
    public function store(Request $request): JsonResponse
    {
        // Strictly sanitize input fields via DTO
        $data = StoreStaffData::from($request->all());

        // Delegate creation to Domain Service
        $staff = $this->staffService->create($data->toArray());

        return $this->successResponse(
            data: StaffResource::make($staff),
            message: 'Staff member created successfully.',
            code: 201
        );
    }

    /**
     * Display the specified staff member.
     */
    public function show(string $id): JsonResponse
    {
        $staff = $this->staffService->getById($id);

        if (!$staff) {
            return $this->errorResponse('Staff member not found.', [], 404, 'NOT_FOUND');
        }

        return $this->successResponse(
            data: StaffResource::make($staff->load(['roles', 'department'])),
            message: 'Staff member fetched successfully.'
        );
    }

    /**
     * Update the specified staff member.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        if (!$this->staffService->getById($id)) {
            return $this->errorResponse('Staff member not found.', [], 404, 'NOT_FOUND');
        }

        $data = StoreStaffData::from($request->all());
        $this->staffService->update($id, $data->toArray());

        return $this->successResponse(
            data: null,
            message: 'Staff member updated successfully.'
        );
    }

    /**
     * Remove the specified staff member.
     */
    public function destroy(string $id): JsonResponse
    {
        if (!$this->staffService->getById($id)) {
            return $this->errorResponse('Staff member not found.', [], 404, 'NOT_FOUND');
        }

        $this->staffService->delete($id);

        return $this->successResponse(
            data: null,
            message: 'Staff member deleted successfully.'
        );
    }
}
