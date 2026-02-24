<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SchoolActivityLogMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Only log for authenticated school users on POST/PUT/PATCH/DELETE
        if (auth()->check() && session()->has('school_id') && in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            
            // Skip certain high-noise routes
            if ($request->routeIs('*.livewire.*') || $request->is('notifications*')) {
                return $response;
            }

            DB::table('school_activity_logs')->insert([
                'id' => Str::uuid(),
                'school_id' => session('school_id'),
                'user_id' => auth()->id(),
                'module' => $this->getModuleFromPath($request->path()),
                'action' => strtolower($request->method()),
                'description' => $this->generateDescription($request),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'properties' => json_encode($request->except(['_token', 'password', 'password_confirmation'])),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return $response;
    }

    protected function getModuleFromPath(string $path): string
    {
        $parts = explode('/', $path);
        return $parts[0] ?? 'general';
    }

    protected function generateDescription(Request $request): string
    {
        return "Performed " . $request->method() . " on " . $request->path();
    }
}
