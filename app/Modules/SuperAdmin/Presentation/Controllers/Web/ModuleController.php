<?php

namespace App\Modules\SuperAdmin\Presentation\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Module;
use App\Modules\SuperAdmin\Repositories\ModuleRepository;
use Illuminate\Support\Str;

class ModuleController extends Controller
{
    protected ModuleRepository $moduleRepo;

    public function __construct(ModuleRepository $moduleRepo)
    {
        $this->moduleRepo = $moduleRepo;
    }

    public function index(Request $request)
    {
        $modules = $this->moduleRepo->getAllPaginated(20);
        return view('superadmin.modules.index', compact('modules'));
    }

    public function edit(Module $module)
    {
        return view('superadmin.modules.edit', compact('module'));
    }

    public function update(Request $request, Module $module)
    {
        $validated = $request->validate([
            'version' => 'nullable|string|max:20',
            'is_beta' => 'sometimes|boolean',
            'status' => 'required|in:active,inactive',
        ]);

        $validated['is_beta'] = $request->has('is_beta');

        $this->moduleRepo->update($module, $validated);

        return redirect()->route('superadmin.modules.index')->with('success', 'Module configuration updated successfully.');
    }
}
