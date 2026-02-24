<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    // RTL languages — UI direction will flip for these
    const RTL_LOCALES = ['ur', 'ar', 'fa', 'he'];

    // Supported locales with metadata
    const SUPPORTED = [
        'en' => ['name' => 'English',    'native' => 'English',    'flag' => '🇬🇧', 'font' => 'Inter',       'rtl' => false],
        'hi' => ['name' => 'Hindi',      'native' => 'हिन्दी',     'flag' => '🇮🇳', 'font' => 'Noto Sans Devanagari', 'rtl' => false],
        'mr' => ['name' => 'Marathi',    'native' => 'मराठी',      'flag' => '🇮🇳', 'font' => 'Noto Sans Devanagari', 'rtl' => false],
        'ta' => ['name' => 'Tamil',      'native' => 'தமிழ்',      'flag' => '🇮🇳', 'font' => 'Noto Sans Tamil',     'rtl' => false],
        'ur' => ['name' => 'Urdu',       'native' => 'اردو',       'flag' => '🇵🇰', 'font' => 'Noto Nastaliq Urdu', 'rtl' => true ],
        'bn' => ['name' => 'Bengali',    'native' => 'বাংলা',      'flag' => '🇧🇩', 'font' => 'Noto Sans Bengali',   'rtl' => false],
        'gu' => ['name' => 'Gujarati',   'native' => 'ગુજરાતી',    'flag' => '🇮🇳', 'font' => 'Noto Sans Gujarati',  'rtl' => false],
        'pa' => ['name' => 'Punjabi',    'native' => 'ਪੰਜਾਬੀ',     'flag' => '🇮🇳', 'font' => 'Noto Sans Gurmukhi',  'rtl' => false],
        'kn' => ['name' => 'Kannada',    'native' => 'ಕನ್ನಡ',      'flag' => '🇮🇳', 'font' => 'Noto Sans Kannada',   'rtl' => false],
        'te' => ['name' => 'Telugu',     'native' => 'తెలుగు',     'flag' => '🇮🇳', 'font' => 'Noto Sans Telugu',    'rtl' => false],
    ];

    /**
     * Handle an incoming request. Determines locale from:
     * 1. ?lang= query param (one-time switch, persists to session)
     * 2. Session 'locale'
     * 3. User's saved language preference (DB)
     * 4. App default
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. One-time switch via query param
        if ($request->has('lang')) {
            $lang = $request->get('lang');
            if (array_key_exists($lang, self::SUPPORTED)) {
                Session::put('locale', $lang);

                // Persist to DB if user is logged in
                if (auth()->check()) {
                    try {
                        auth()->user()->update(['preferred_language' => $lang]);
                    } catch (\Throwable $e) {
                        // Silently fail if column doesn't exist yet
                    }
                }
            }
            // Redirect to clean URL (remove ?lang from URL)
            return redirect($request->url());
        }

        // 2. Load from session
        $locale = Session::get('locale');

        // 3. Load from DB user preference
        if (!$locale && auth()->check()) {
            try {
                $locale = auth()->user()->preferred_language ?? null;
            } catch (\Throwable $e) {
                //
            }
        }

        // 4. Fallback to app default
        if (!$locale || !array_key_exists($locale, self::SUPPORTED)) {
            $locale = config('app.locale', 'en');
        }

        // Apply the locale
        App::setLocale($locale);
        Session::put('locale', $locale);

        // Share RTL flag and locale info with all views
        $localeInfo = self::SUPPORTED[$locale] ?? self::SUPPORTED['en'];
        view()->share('currentLocale',   $locale);
        view()->share('isRtl',           $localeInfo['rtl']);
        view()->share('localeName',      $localeInfo['name']);
        view()->share('localeNative',    $localeInfo['native']);
        view()->share('localeFont',      $localeInfo['font']);
        view()->share('supportedLocales', self::SUPPORTED);

        return $next($request);
    }

    /** Helper: is a given locale RTL? */
    public static function isRtl(string $locale): bool
    {
        return in_array($locale, self::RTL_LOCALES);
    }
}
