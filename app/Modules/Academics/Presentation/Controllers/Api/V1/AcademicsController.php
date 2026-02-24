<?php

namespace App\Modules\Academics\Presentation\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Modules\Academics\Domain\Models\SchoolClass;
use App\Modules\Academics\Domain\Models\Section;
use App\Modules\Academics\Application\DTOs\StoreClassData;
use App\Modules\Academics\Application\DTOs\StoreSectionData;
use App\Modules\Academics\Presentation\Resources\V1\ClassResource;
use App\Modules\Academics\Presentation\Resources\V1\SectionResource;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AcademicsController extends Controller
{
    use ApiResponse;

    // --- CLASSES ---

    /**
     * Display a listing of the classes, eager loading their sections.
     */
    public function indexClasses(Request $request): JsonResponse
    {
        // Typically, this would be abstracted to an AcademicsService.
        // For brevity in structural API refactoring, we use Eloquent directly.
        $classes = SchoolClass::with('sections')->get();

        return $this->successResponse(
            data: ClassResource::collection($classes),
            message: 'Classes fetched successfully.'
        );
    }

    /**
     * Store a newly created class.
     */
    public function storeClass(Request $request): JsonResponse
    {
        $data = StoreClassData::from($request->all());

        $class = SchoolClass::create($data->toArray());

        return $this->successResponse(
            data: ClassResource::make($class),
            message: 'Class created successfully.',
            code: 201
        );
    }

    /**
     * Display the specified class.
     */
    public function showClass(string $id): JsonResponse
    {
        $class = SchoolClass::with('sections')->find($id);

        if (!$class) {
            return $this->errorResponse('Class not found.', [], 404, 'NOT_FOUND');
        }

        return $this->successResponse(
            data: ClassResource::make($class),
            message: 'Class fetched successfully.'
        );
    }

    public function destroyClass(string $id): JsonResponse
    {
        $class = SchoolClass::find($id);
        if (!$class) {
            return $this->errorResponse('Class not found.', [], 404, 'NOT_FOUND');
        }
        $class->delete();
        return $this->successResponse(null, 'Class deleted successfully.');
    }

    // --- SECTIONS ---

    public function indexSections(Request $request): JsonResponse
    {
        $sections = Section::withCount('students')->get();

        return $this->successResponse(
            data: SectionResource::collection($sections),
            message: 'Sections fetched successfully.'
        );
    }

    public function storeSection(Request $request): JsonResponse
    {
        $data = StoreSectionData::from($request->all());

        $section = Section::create($data->toArray());

        return $this->successResponse(
            data: SectionResource::make($section),
            message: 'Section created successfully.',
            code: 201
        );
    }

    public function destroySection(string $id): JsonResponse
    {
        $section = Section::find($id);
        if (!$section) {
            return $this->errorResponse('Section not found.', [], 404, 'NOT_FOUND');
        }
        $section->delete();
        return $this->successResponse(null, 'Section deleted successfully.');
    }
}
