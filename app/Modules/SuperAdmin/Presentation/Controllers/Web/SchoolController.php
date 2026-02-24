<?php

namespace App\Modules\SuperAdmin\Presentation\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\School;
use Spatie\Permission\Models\Role;
use DB;

class SchoolController extends Controller
{
    /**
     * Display a listing of schools.
     */
    public function index(Request $request)
    {
        $query = School::with(['tenant.domains', 'plan']);

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('udise_code', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($request->has('status') && $request->input('status') !== 'all' && !empty($request->status)) {
            $query->where('status', $request->input('status'));
        }

        if ($request->has('plan_id') && $request->input('plan_id') !== 'all' && !empty($request->plan_id)) {
            $query->where('plan_id', $request->input('plan_id'));
        }
        
        // Extract State/City filters from JSON 'address' column if present
        if ($request->has('state') && !empty($request->state)) {
            $query->whereJsonContains('address->state', $request->input('state'));
        }
        
        if ($request->has('city') && !empty($request->city)) {
            $query->whereJsonContains('address->city', $request->input('city'));
        }

        $schools = $query->paginate(15)->appends($request->all());
        
        // Get all active plans for the dropdown
        $plans = DB::table('plans')->where('is_active', 1)->get();
        
        // To populate state/city dropdowns, we could pluck from DB, but for now we'll pass an empty array or simple logic.
        // Wait, for scalability we skip getting distinct JSON values and just use text inputs for State/City filters.
        
        return view('superadmin.schools.index', compact('schools', 'plans'));
    }

    /**
     * Show the form for creating a new school.
     */
    public function create()
    {
        $plans = DB::table('plans')->where('is_active', 1)->get();
        return view('superadmin.schools.create', compact('plans'));
    }

    /**
     * Store a newly created school by executing SchoolCreatorService.
     */
    public function store(Request $request, \App\Modules\SuperAdmin\Application\Services\SchoolCreatorService $service)
    {
        try {
            $dto = \App\Modules\SuperAdmin\Application\DTOs\StoreSchoolData::fromRequest($request);
            $service->execute($dto);
            return redirect()->route('superadmin.schools.index')->with('success', 'School created and deployed successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Deployment Failed: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified school details.
     */
    public function show(School $school)
    {
        $school->load(['tenant.domains', 'plan']);
        return view('superadmin.schools.show', compact('school'));
    }

    /**
     * Show the form for editing the specified school.
     */
    public function edit(School $school)
    {
        $plans = DB::table('plans')->where('is_active', 1)->get();
        // Load active modules to allow assigning to school
        $modules = \App\Models\Module::where('status', 'active')->orderBy('name')->get();
        // Load the school's currently assigned module IDs
        $schoolModuleIds = $school->modules()->pluck('modules.id')->toArray();

        return view('superadmin.schools.edit', compact('school', 'plans', 'modules', 'schoolModuleIds'));
    }

    /**
     * Update the specified school.
     */
    public function update(Request $request, School $school)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:active,inactive,trial,suspended',
            'plan_id' => 'required|exists:plans,id',
            'module_ids' => 'nullable|array',
            'module_ids.*' => 'exists:modules,id',
        ]);

        $school->update([
            'name' => $validated['name'],
            'status' => $validated['status'],
            'plan_id' => $validated['plan_id']
        ]);

        if (isset($validated['module_ids'])) {
            $school->modules()->sync($validated['module_ids']);
        } else {
            $school->modules()->sync([]);
        }

        return redirect()->route('superadmin.schools.index')->with('success', 'School and module assignments updated successfully.');
    }

    /**
     * Remove the specified school.
     */
    public function destroy(School $school)
    {
        $school->delete();
        return redirect()->route('superadmin.schools.index')->with('success', 'School suspended/deleted.');
    }

    /**
     * Show the School Status Control view.
     */
    public function status(Request $request)
    {
        $query = School::with(['tenant.domains', 'plan']);

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('udise_code', 'like', "%{$search}%");
        }

        if ($request->has('status') && $request->input('status') !== 'all') {
            $query->where('status', $request->input('status'));
        }

        $schools = $query->paginate(20);
        return view('superadmin.schools.status', compact('schools'));
    }

    /**
     * Bulk update school statuses.
     */
    public function updateStatus(Request $request)
    {
        $request->validate([
            'school_ids' => 'required|array',
            'school_ids.*' => 'exists:schools,id',
            'status' => 'required|in:active,inactive,trial,suspended',
        ]);

        School::whereIn('id', $request->school_ids)->update(['status' => $request->status]);

        return redirect()->route('superadmin.schools.status')->with('success', 'School statuses updated successfully.');
    }
}
