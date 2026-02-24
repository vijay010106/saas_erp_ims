<?php

namespace App\Modules\Academics\Presentation\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Modules\Academics\Domain\Services\AcademicService;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    protected $academicService;

    public function __construct(AcademicService $academicService)
    {
        $this->academicService = $academicService;
    }

    public function index()
    {
        $classes = $this->academicService->getAllClasses();
        return view('modules.academics.classes', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:active,inactive'
        ]);

        $this->academicService->storeClass($validated);

        return back()->with('success', 'Class created successfully');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:active,inactive'
        ]);

        $this->academicService->updateClass($id, $validated);

        return back()->with('success', 'Class updated successfully');
    }

    public function destroy($id)
    {
        $this->academicService->deleteClass($id);
        return back()->with('success', 'Class deleted successfully');
    }
}
