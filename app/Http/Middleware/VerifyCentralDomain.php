<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyCentralDomain
{
    /**
     * Handle an incoming request.
     * Ensures Super Admin routes are ONLY accessible via the central domain/IP.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $centralDomains = config('tenancy.central_domains');
        $host = $request->getHost();

        if (!in_array($host, $centralDomains)) {
            \Illuminate\Support\Facades\Log::warning('VerifyCentralDomain: Forbidden access attempt', [
                'host' => $host,
                'central_domains' => $centralDomains,
                'url' => $request->fullUrl()
            ]);
            
            abort(403, "Access restricted to central domains. Current host: $host. Supported: " . implode(', ', $centralDomains));
        }

        return $next($request);
    }
}
