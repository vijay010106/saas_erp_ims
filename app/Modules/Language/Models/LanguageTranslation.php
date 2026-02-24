<?php

namespace App\Modules\Language\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;

class LanguageTranslation extends Model
{
    use HasUuids, HasTenancy;

    protected $table = 'language_translations';

    protected $fillable = [
        'school_id', 'locale', 'key', 'value', 'is_custom', 'created_by',
    ];

    /**
     * Load all custom translations for a school+locale into Laravel's translator.
     * Call this once on app boot or locale switch.
     */
    public static function loadCustomTranslations(string $locale, ?string $schoolId = null): void
    {
        $cacheKey = "translations.{$schoolId}.{$locale}";
        $translations = Cache::remember($cacheKey, 3600, function () use ($locale, $schoolId) {
            return self::where('locale', $locale)
                ->where(function ($q) use ($schoolId) {
                    $q->where('school_id', $schoolId)->orWhereNull('school_id');
                })
                ->pluck('value', 'key')
                ->toArray();
        });

        // Merge into Laravel translator namespace 'custom'
        if (!empty($translations)) {
            App::make('translator')->addLines($translations, $locale);
        }
    }

    /** Clear cache when a translation is saved */
    public static function clearCache(string $locale, ?string $schoolId = null): void
    {
        Cache::forget("translations.{$schoolId}.{$locale}");
    }
}
