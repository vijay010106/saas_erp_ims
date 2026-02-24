<?php

namespace App\Modules\SuperAdmin\Presentation\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Plan;
use App\Modules\SuperAdmin\Repositories\PlanRepository;
use App\Modules\SuperAdmin\Requests\StorePlanRequest;
use Illuminate\Support\Str;

class PlanController extends Controller
{
    protected PlanRepository $planRepo;

    public function __construct(PlanRepository $planRepo)
    {
        $this->planRepo = $planRepo;
    }

    /**
     * Display a listing of the plans.
     */
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'status']);
        
        $query = $this->planRepo->getModel()->newQuery();

        if (!empty($filters['search'])) {
            $query->where('name', 'like', "%{$filters['search']}%");
        }

        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('status', $filters['status']);
        }

        $plans = $query->latest()->paginate(10)->appends($request->all());

        return view('superadmin.plans.index', compact('plans'));
    }

    /**
     * Show the form for creating a new plan.
     */
    public function create()
    {
        return view('superadmin.plans.create');
    }

    /**
     * Store a newly created plan in storage.
     */
    public function store(StorePlanRequest $request)
    {
        $validated = $request->validated();

        $validated['slug'] = Str::slug($validated['name']);
        
        // As per seeder/views logic: storing price as cents/paise
        $validated['price'] = $validated['price'] * 100;
        
        $validated['features'] = [];

        $this->planRepo->create($validated);

        return redirect()->route('superadmin.plans.index')->with('success', 'Subscription Plan created successfully.');
    }

    /**
     * Display the specified plan.
     */
    public function show(Plan $plan)
    {
        $plan->loadCount('schools');
        return view('superadmin.plans.show', compact('plan'));
    }

    /**
     * Show the form for editing the specified plan.
     */
    public function edit(Plan $plan)
    {
        return view('superadmin.plans.edit', compact('plan'));
    }

    /**
     * Update the specified plan in storage.
     */
    public function update(StorePlanRequest $request, Plan $plan)
    {
        $validated = $request->validated();

        if ($plan->name !== $validated['name']) {
             $validated['slug'] = Str::slug($validated['name']);
        }

        $validated['price'] = $validated['price'] * 100;

        $this->planRepo->update($plan, $validated);

        return redirect()->route('superadmin.plans.index')->with('success', 'Subscription Plan updated successfully.');
    }

    /**
     * Remove the specified plan from storage.
     */
    public function destroy(Plan $plan)
    {
        if ($plan->schools()->exists()) {
            return redirect()->route('superadmin.plans.index')->with('error', 'Cannot delete plan as it is assigned to one or more schools.');
        }

        $this->planRepo->delete($plan);

        return redirect()->route('superadmin.plans.index')->with('success', 'Subscription Plan deleted successfully.');
    }
}
