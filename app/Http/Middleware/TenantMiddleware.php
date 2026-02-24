<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip for specific routes if necessary (e.g., login, global assets)
        if ($request->is('login') || $request->is('logout') || $request->is('assets/*')) {
            return $next($request);
        }

        // Bypass school identification for super admins if no school_id is provided
        if (auth()->check() && auth()->user()->isSuperAdmin() && !$request->has('school_id') && !$request->header('X-School-ID')) {
            return $next($request);
        }

        $schoolId = $request->header('X-School-ID');

        if (!$schoolId && $request->hasSession()) {
            $schoolId = $request->session()->get('school_id');
        }

        // If authenticated and has school_id, ensure session sync
        if (auth()->check() && auth()->user()->school_id) {
            $schoolId = auth()->user()->school_id;
        }

        if ($schoolId && $request->hasSession()) {
            $request->session()->put('school_id', $schoolId);
        }

        return $next($request);
    }
}
