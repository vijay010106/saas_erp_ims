<?php

namespace App\Modules\School\Controllers;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\SchoolSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SettingsController extends Controller
{
    public function index(Request $request)
    {
        $school = School::where('id', session('school_id'))->firstOrFail();
        $settings = SchoolSetting::where('school_id', $school->id)->get()->pluck('value', 'key');
        
        $tab = $request->get('tab', 'profile');
        
        return view('modules.school.settings.index', compact('school', 'settings', 'tab'));
    }

    public function updateProfile(Request $request)
    {
        $school = School::where('id', session('school_id'))->firstOrFail();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'udise_code' => 'nullable|string|max:50',
            'board' => 'nullable|string|max:100',
            'gst_number' => 'nullable|string|max:50',
            'address.street' => 'nullable|string',
            'address.city' => 'nullable|string',
            'address.state' => 'nullable|string',
            'address.zip' => 'nullable|string',
            'contact_info.email' => 'nullable|email',
            'contact_info.phone' => 'nullable|string',
        ]);

        $school->update($validated);

        if ($request->hasFile('logo')) {
            if ($school->logo) {
                Storage::disk('public')->delete($school->logo);
            }
            $path = $request->file('logo')->store('school_logos', 'public');
            $school->update(['logo' => $path]);
        }

        return back()->with('success', 'School profile updated successfully');
    }

    public function updateSettings(Request $request)
    {
        $schoolId = session('school_id');
        $type = $request->input('type', 'general');
        $settings = $request->except(['_token', 'type']);

        foreach ($settings as $key => $value) {
            SchoolSetting::updateOrCreate(
                ['school_id' => $schoolId, 'key' => $key],
                ['value' => $value, 'type' => $type]
            );
        }

        return back()->with('success', ucfirst($type) . ' settings updated successfully');
    }
}
