<?php

namespace App\Modules\Academics\Presentation\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Modules\Academics\Domain\Services\AcademicService;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    protected $academicService;

    public function __construct(AcademicService $academicService)
    {
        $this->academicService = $academicService;
    }

    public function index()
    {
        $sections = $this->academicService->getAllSections();
        $classes = $this->academicService->getAllClasses();
        $teachers = $this->academicService->getStaff();
        
        return view('modules.academics.sections', compact('sections', 'classes', 'teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|uuid|exists:classes,id',
            'teacher_id' => 'nullable|uuid|exists:staff,id',
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:active,inactive'
        ]);

        $this->academicService->storeSection($validated);

        return back()->with('success', 'Section created successfully');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'class_id' => 'required|uuid|exists:classes,id',
            'teacher_id' => 'nullable|uuid|exists:staff,id',
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:active,inactive'
        ]);

        $this->academicService->updateSection($id, $validated);

        return back()->with('success', 'Section updated successfully');
    }

    public function destroy($id)
    {
        $this->academicService->deleteSection($id);
        return back()->with('success', 'Section deleted successfully');
    }
}
