<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Traits\ApiResponse;

class TenantFeatureMiddleware
{
    use ApiResponse;

    /**
     * Handle an incoming request.
     * Ensure the current tenant (School) has access to the requested feature module.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $feature): Response
    {
        // 1. Get current tenant from context (e.g. injected by stancl/tenancy)
        $tenant = app('tenant');

        if (!$tenant) {
            return $this->errorResponse('Tenant context not initialized.', [], 403, 'NO_TENANT_CONTEXT');
        }

        // 2. Load the school's active subscription plan from the Central DB
        $school = $tenant->school()->with('plan')->first();

        if (!$school || !$school->plan) {
            return $this->errorResponse('No active subscription found.', [], 402, 'PAYMENT_REQUIRED');
        }

        // 3. Check if the plan's features JSON array contains the requested feature
        // Example feature strings: 'transport', 'hostel', 'sms_gateway'
        $features = $school->plan->features ?? [];

        if (!in_array($feature, $features)) {
            return $this->errorResponse(
                message: "Your current plan ({$school->plan->name}) does not include access to the '{$feature}' module. Please upgrade your subscription.",
                code: 403,
                errorCode: 'FEATURE_NOT_INCLUDED'
            );
        }

        return $next($request);
    }
}
