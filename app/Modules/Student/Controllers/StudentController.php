<?php

namespace App\Modules\Student\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentDocument;
use App\Modules\Student\Application\Services\StudentService;
use App\Modules\Academics\Domain\Services\AcademicService;
use App\Modules\Academics\Domain\Models\Section;
use App\Modules\Student\Requests\StoreStudentRequest;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    use ApiResponse;

    protected $studentService;
    protected $academicService;

    public function __construct(StudentService $studentService, AcademicService $academicService)
    {
        $this->studentService = $studentService;
        $this->academicService = $academicService;
    }

    public function index(Request $request)
    {
        $students = Student::with(['schoolClass', 'section', 'parent', 'academicYear'])
            ->when($request->class_id,    fn($q) => $q->where('class_id', $request->class_id))
            ->when($request->section_id,  fn($q) => $q->where('section_id', $request->section_id))
            ->when($request->gender,      fn($q) => $q->where('gender', $request->gender))
            ->when($request->category,    fn($q) => $q->where('category', $request->category))
            ->when($request->status,      fn($q) => $q->where('status', $request->status))
            ->when($request->search, fn($q) => $q->where(function($q) use ($request) {
                $q->where('first_name', 'like', "%{$request->search}%")
                  ->orWhere('last_name', 'like', "%{$request->search}%")
                  ->orWhere('admission_number', 'like', "%{$request->search}%");
            }))
            ->latest()->get();

        $classes  = $this->academicService->getAllClasses();
        $sections = $this->academicService->getAllSections();

        if ($request->expectsJson()) {
            return $this->successResponse($students, 'Students fetched successfully');
        }

        return view('modules.student.index', compact('students', 'classes', 'sections'));
    }

    public function create()
    {
        $classes      = $this->academicService->getAllClasses();
        $academicYears = $this->academicService->getAllAcademicYears();
        $activeYear   = $this->academicService->getActiveAcademicYear();
        return view('modules.student.create', compact('classes', 'academicYears', 'activeYear'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name'       => 'required|string|max:100',
            'last_name'        => 'nullable|string|max:100',
            'gender'           => 'required|in:male,female,other',
            'dob'              => 'required|date',
            'admission_number' => 'required|string|unique:students,admission_number',
            'roll_number'      => 'nullable|string',
            'class_id'         => 'required|uuid|exists:classes,id',
            'section_id'       => 'required|uuid|exists:sections,id',
            'academic_year_id' => 'required|uuid|exists:academic_years,id',
            'admission_date'   => 'required|date',
            'religion'         => 'nullable|string',
            'category'         => 'required|in:GEN,OBC,SC,ST,EWS',
            'adhaar_no'        => 'nullable|string|max:12',
            'udise_code'       => 'nullable|string',
            'blood_group'      => 'nullable|string',
            'email'            => 'nullable|email',
            'phone'            => 'nullable|string',
            'address'          => 'nullable|string',
            'emergency_contact'=> 'nullable|string',
            'nationality'      => 'nullable|string',
            'mother_tongue'    => 'nullable|string',
            // Parent
            'father_name'      => 'required|string',
            'father_phone'     => 'required|string',
            'mother_name'      => 'nullable|string',
            'mother_phone'     => 'nullable|string',
            'guardian_name'    => 'nullable|string',
            // Previous School
            'prev_school_name'  => 'nullable|string',
            'prev_school_class' => 'nullable|string',
            'tc_number'         => 'nullable|string',
            'tc_date'           => 'nullable|date',
            // Medical
            'medical_condition'     => 'nullable|string',
            'allergies'             => 'nullable|string',
            'doctor_name'           => 'nullable|string',
            'doctor_phone'          => 'nullable|string',
            'vaccination_status'    => 'nullable|in:complete,partial,unknown',
            'height_cm'             => 'nullable|numeric',
            'weight_kg'             => 'nullable|numeric',
            // Academic extras
            'disability_status'     => 'nullable|string',
            'is_rte'                => 'nullable|boolean',
            // Parent extras
            'father_qualification'  => 'nullable|string',
            'father_occupation'     => 'nullable|string',
            'father_annual_income'  => 'nullable|numeric',
            'mother_qualification'  => 'nullable|string',
            'guardian_relation'     => 'nullable|string',
            'guardian_phone'        => 'nullable|string',
            // Prev school extras
            'prev_school_percentage'=> 'nullable|string',
            'leaving_reason'        => 'nullable|string',
            'prev_school_remarks'   => 'nullable|string',
            'admission_remarks'     => 'nullable|string',
            'student_photo'         => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('student_photo')) {
            $data['student_photo'] = $request->file('student_photo')->store('students/photos', 'public');
        }

        // Auto-create parent record
        if (!$request->filled('parent_id') && $request->filled('father_name')) {
            $parent = \App\Models\SchoolParent::create([
                'school_id'    => session('school_id'),
                'first_name'   => $request->father_name,
                'last_name'    => '',
                'father_name'  => $request->father_name,
                'father_phone' => $request->father_phone,
                'mother_name'  => $request->mother_name ?? '',
                'mother_phone' => $request->mother_phone ?? '',
                'phone'        => $request->father_phone,
                'status'       => 'active'
            ]);
            $data['parent_id'] = $parent->id;
        }

        $data['school_id'] = session('school_id');
        $student = $this->studentService->create($data);

        return redirect()->route('students.show', $student->id)->with('success', 'Student admitted successfully!');
    }

    public function show(Request $request, string $id)
    {
        $student = Student::with([
            'schoolClass', 'section', 'parent', 'academicYear', 'documents', 'promotions'
        ])->findOrFail($id);

        $classes = $this->academicService->getAllClasses();
        $academicYears = $this->academicService->getAllAcademicYears();

        if ($request->expectsJson()) {
            return $this->successResponse($student, 'Student profile fetched successfully');
        }

        return view('modules.student.show', compact('student', 'classes', 'academicYears'));
    }

    public function edit(string $id)
    {
        $student      = $this->studentService->getById($id);
        $classes      = $this->academicService->getAllClasses();
        $academicYears = $this->academicService->getAllAcademicYears();
        $sections     = Section::where('class_id', $student->class_id)->get();
        return view('modules.student.edit', compact('student', 'classes', 'academicYears', 'sections'));
    }

    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'first_name'        => 'required|string|max:100',
            'last_name'         => 'nullable|string|max:100',
            'gender'            => 'required|in:male,female,other',
            'dob'               => 'required|date',
            'roll_number'       => 'nullable|string',
            'class_id'          => 'required|uuid|exists:classes,id',
            'section_id'        => 'required|uuid|exists:sections,id',
            'academic_year_id'  => 'required|uuid|exists:academic_years,id',
            'category'          => 'required|in:GEN,OBC,SC,ST,EWS',
            'adhaar_no'         => 'nullable|string|max:12',
            'udise_code'        => 'nullable|string',
            'blood_group'       => 'nullable|string',
            'email'             => 'nullable|email',
            'phone'             => 'nullable|string',
            'address'           => 'nullable|string',
            'emergency_contact' => 'nullable|string',
            'nationality'       => 'nullable|string',
            'mother_tongue'     => 'nullable|string',
            'prev_school_name'  => 'nullable|string',
            'prev_school_class' => 'nullable|string',
            'tc_number'         => 'nullable|string',
            'tc_date'           => 'nullable|date',
            'medical_condition' => 'nullable|string',
            'allergies'         => 'nullable|string',
            'doctor_name'       => 'nullable|string',
            'doctor_phone'      => 'nullable|string',
            'status'            => 'required|in:active,inactive,graduated,left',
            'student_photo'     => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('student_photo')) {
            $data['student_photo'] = $request->file('student_photo')->store('students/photos', 'public');
        }

        $this->studentService->update($id, $data);

        return redirect()->route('students.show', $id)->with('success', 'Student updated successfully');
    }

    public function destroy(Request $request, string $id)
    {
        $this->studentService->delete($id);

        if ($request->expectsJson()) {
            return $this->successResponse(null, 'Student record deleted successfully');
        }

        return redirect()->route('students.index')->with('success', 'Student deleted successfully');
    }

    // ─── SECTIONS BY CLASS (API) ─────────────────────────────────────────────

    public function sectionsByClass($classId)
    {
        $sections = Section::where('class_id', $classId)->get(['id', 'name', 'capacity']);
        return response()->json($sections);
    }

    // ─── DOCUMENT UPLOAD ─────────────────────────────────────────────────────

    public function uploadDocument(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'type' => 'required|string',
            'file' => 'required|file|max:5120',
        ]);

        $path = $request->file('file')->store('students/documents', 'public');

        StudentDocument::create([
            'school_id'  => session('school_id'),
            'student_id' => $id,
            'name'       => $validated['name'],
            'type'       => $validated['type'],
            'file_path'  => $path,
        ]);

        return back()->with('success', 'Document uploaded successfully');
    }

    public function deleteDocument(string $docId)
    {
        $doc = StudentDocument::findOrFail($docId);
        \Storage::disk('public')->delete($doc->file_path);
        $doc->delete();
        return back()->with('success', 'Document deleted');
    }

    // ─── ID CARD ─────────────────────────────────────────────────────────────

    public function idCard(string $id)
    {
        $student = Student::with(['schoolClass', 'section', 'parent', 'academicYear'])->findOrFail($id);
        return view('modules.student.id_card', compact('student'));
    }

    // ─── PROMOTION ───────────────────────────────────────────────────────────

    public function promotionIndex()
    {
        $classes      = $this->academicService->getAllClasses();
        $academicYears = $this->academicService->getAllAcademicYears();
        $students     = Student::with(['schoolClass', 'section', 'academicYear'])->where('status', 'active')->latest()->get();
        return view('modules.student.promotion', compact('classes', 'academicYears', 'students'));
    }

    public function promote(Request $request, string $id)
    {
        $validated = $request->validate([
            'to_class_id'      => 'required|uuid|exists:classes,id',
            'to_section_id'    => 'required|uuid|exists:sections,id',
            'academic_year_id' => 'required|uuid|exists:academic_years,id',
            'result'           => 'required|in:pass,fail,detained',
            'remarks'          => 'nullable|string',
        ]);

        $student = $this->studentService->getById($id);

        \App\Models\StudentPromotion::create([
            'school_id'             => session('school_id'),
            'student_id'            => $id,
            'from_academic_year_id' => $student->academic_year_id,
            'to_academic_year_id'   => $validated['academic_year_id'],
            'from_class_id'         => $student->class_id,
            'to_class_id'           => $validated['to_class_id'],
            'status'                => $validated['result'],
        ]);

        if ($validated['result'] !== 'fail') {
            $this->studentService->update($id, [
                'class_id'         => $validated['to_class_id'],
                'section_id'       => $validated['to_section_id'],
                'academic_year_id' => $validated['academic_year_id'],
            ]);
        }

        return redirect()->route('students.show', $id)->with('success', 'Student promotion recorded successfully');
    }
}
