<?php

namespace App\Modules\Language\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Middleware\SetLocale;
use App\Modules\Language\Models\LanguageTranslation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

class LanguageController extends Controller
{
    // ─── ADMIN PANEL ─────────────────────────────────────────────────────────

    public function index()
    {
        $currentLocale  = app()->getLocale();
        $supported      = SetLocale::SUPPORTED;

        // Load English keys from JSON file as the master key list
        $masterKeys = $this->getMasterKeys('en');

        // Load translations for all supported locales
        $translations = [];
        foreach (array_keys($supported) as $locale) {
            $filePath = base_path("lang/{$locale}.json");
            $translations[$locale] = File::exists($filePath)
                ? json_decode(File::get($filePath), true) ?? []
                : [];
        }

        // DB custom overrides for this school
        $schoolId = session('school_id');
        $customOverrides = LanguageTranslation::where('school_id', $schoolId)
            ->get()
            ->groupBy('locale')
            ->map(fn($items) => $items->pluck('value', 'key'));

        // Coverage stats
        $coverage = [];
        foreach (array_keys($supported) as $locale) {
            $keys     = count($masterKeys);
            $filled   = count(array_filter($translations[$locale] ?? [], fn($v) => $v !== ''));
            $coverage[$locale] = $keys > 0 ? round(($filled / $keys) * 100) : 0;
        }

        return view('modules.language.index', compact(
            'currentLocale', 'supported', 'masterKeys', 'translations', 'customOverrides', 'coverage'
        ));
    }

    // ─── LANGUAGE SWITCHER (quick switch from dropdown) ───────────────────────

    public function switch(Request $request)
    {
        $locale = $request->input('locale', 'en');
        if (!array_key_exists($locale, SetLocale::SUPPORTED)) {
            return back()->with('error', 'Unsupported language.');
        }

        session(['locale' => $locale]);
        App::setLocale($locale);

        // Persist to user
        if (auth()->check()) {
            try {
                auth()->user()->update(['preferred_language' => $locale]);
            } catch (\Throwable) {}
        }

        return redirect()->back()->with('success', '✅ Language changed to ' . SetLocale::SUPPORTED[$locale]['native']);
    }

    // ─── SAVE CUSTOM TRANSLATION OVERRIDES ───────────────────────────────────

    public function saveCustom(Request $request)
    {
        $request->validate([
            'locale'         => 'required|string|max:10',
            'translations'   => 'required|array',
            'translations.*' => 'nullable|string|max:1000',
        ]);

        $locale   = $request->input('locale');
        $schoolId = session('school_id');
        $saved    = 0;

        foreach ($request->input('translations') as $key => $value) {
            if ($value === null || $value === '') {
                // Remove override if cleared
                LanguageTranslation::where('school_id', $schoolId)
                    ->where('locale', $locale)
                    ->where('key', $key)
                    ->delete();
                continue;
            }

            LanguageTranslation::updateOrCreate(
                ['school_id' => $schoolId, 'locale' => $locale, 'key' => $key],
                ['value' => $value, 'is_custom' => true, 'created_by' => auth()->id()]
            );
            $saved++;
        }

        // Clear cache
        LanguageTranslation::clearCache($locale, $schoolId);

        return back()->with('success', "✅ {$saved} custom translations saved for " . (SetLocale::SUPPORTED[$locale]['name'] ?? $locale));
    }

    // ─── EXPORT TRANSLATIONS TO JSON FILE ─────────────────────────────────────

    public function export(string $locale)
    {
        if (!array_key_exists($locale, SetLocale::SUPPORTED)) {
            abort(404);
        }

        $filePath = base_path("lang/{$locale}.json");
        $content  = File::exists($filePath) ? File::get($filePath) : '{}';

        return response($content, 200)
            ->header('Content-Type', 'application/json')
            ->header('Content-Disposition', "attachment; filename=\"{$locale}.json\"");
    }

    // ─── IMPORT JSON FILE ─────────────────────────────────────────────────────

    public function import(Request $request, string $locale)
    {
        $request->validate([
            'json_file' => 'required|file|mimes:json|max:2048',
        ]);

        if (!array_key_exists($locale, SetLocale::SUPPORTED)) {
            return back()->with('error', 'Unsupported locale.');
        }

        $file    = $request->file('json_file');
        $content = file_get_contents($file->getRealPath());
        $data    = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return back()->with('error', 'Invalid JSON file.');
        }

        // Save to lang/{locale}.json
        File::put(base_path("lang/{$locale}.json"), json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return back()->with('success', "✅ " . SetLocale::SUPPORTED[$locale]['name'] . " translations imported (" . count($data) . " keys).");
    }

    // ─── DELETE CUSTOM OVERRIDE ───────────────────────────────────────────────

    public function deleteCustom(Request $request)
    {
        $request->validate(['locale' => 'required', 'key' => 'required']);
        $schoolId = session('school_id');

        LanguageTranslation::where('school_id', $schoolId)
            ->where('locale', $request->locale)
            ->where('key', $request->key)
            ->delete();

        LanguageTranslation::clearCache($request->locale, $schoolId);

        return back()->with('success', 'Custom override removed.');
    }

    // ─── HELPER ──────────────────────────────────────────────────────────────

    private function getMasterKeys(string $locale = 'en'): array
    {
        $filePath = base_path("lang/{$locale}.json");
        if (!File::exists($filePath)) return [];
        $data = json_decode(File::get($filePath), true);
        return $data ? array_keys($data) : [];
    }
}
