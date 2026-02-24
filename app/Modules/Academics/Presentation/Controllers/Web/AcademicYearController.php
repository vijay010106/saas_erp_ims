<?php

namespace App\Modules\Academics\Presentation\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Modules\Academics\Domain\Models\AcademicYear;
use App\Modules\Academics\Domain\Services\AcademicService;
use App\Models\Student;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    protected AcademicService $academicService;

    public function __construct(AcademicService $academicService)
    {
        $this->academicService = $academicService;
    }

    public function index()
    {
        $academicYears = $this->academicService->getAllAcademicYears();
        $classes       = $this->academicService->getAllClasses();
        return view('modules.academics.academic_years', compact('academicYears', 'classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after:start_date',
            'is_active'  => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $this->academicService->storeAcademicYear($validated);

        return back()->with('success', 'Academic session created successfully');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after:start_date',
            'is_active'  => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $this->academicService->updateAcademicYear($id, $validated);

        return back()->with('success', 'Academic session updated successfully');
    }

    public function activate($id)
    {
        // Deactivate all first
        AcademicYear::where('school_id', session('school_id'))->update(['is_active' => false]);

        $year = AcademicYear::findOrFail($id);
        $year->update(['is_active' => true, 'status' => 'active']);

        return back()->with('success', "'{$year->name}' set as active session");
    }

    public function archive($id)
    {
        $year = AcademicYear::findOrFail($id);

        if ($year->is_active) {
            return back()->with('error', 'Cannot archive the current active session. Activate another session first.');
        }

        $year->update(['status' => 'archived']);

        return back()->with('success', "'{$year->name}' archived successfully");
    }

    public function promote(Request $request)
    {
        $validated = $request->validate([
            'from_year_id'  => 'required|uuid|exists:academic_years,id',
            'to_year_id'    => 'required|uuid|exists:academic_years,id|different:from_year_id',
            'class_id'      => 'required|uuid|exists:classes,id',
            'to_class_id'   => 'nullable|uuid|exists:classes,id',
            'to_section_id' => 'nullable|uuid|exists:sections,id',
        ]);

        // Load all students from the source year + class
        $students = Student::where('academic_year_id', $validated['from_year_id'])
            ->where('class_id', $validated['class_id'])
            ->pluck('id')
            ->toArray();

        if (empty($students)) {
            return back()->with('error', 'No students found in the selected class and academic year.');
        }

        $validated['students'] = $students;

        try {
            $this->academicService->promoteStudents($validated);
            return back()->with('success', count($students) . ' students promoted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Promotion failed: ' . $e->getMessage());
        }
    }
}
