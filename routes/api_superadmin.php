<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\VerifyCentralDomain;

/*
|--------------------------------------------------------------------------
| Super Admin API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your Super Admin dashboard.
| These routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group as well as "auth:sanctum".
|
*/

Route::middleware(['api', 'auth:sanctum', 'role:super-admin', VerifyCentralDomain::class])->group(function () {
    
    // Base Check
    Route::get('/health', function () {
        return response()->json(['status' => 'Super Admin API is online.']);
    });

    // Dashboard Analytics (Control Tower)
    Route::get('/dashboard/metrics', [\App\Modules\SuperAdmin\Presentation\Controllers\Api\V1\DashboardController::class, 'getMetrics']);
    Route::get('/dashboard/charts', [\App\Modules\SuperAdmin\Presentation\Controllers\Api\V1\DashboardController::class, 'getChartData']);

    // School (Tenant) Management
    Route::apiResource('schools', \App\Modules\SuperAdmin\Presentation\Controllers\Api\V1\SchoolController::class);

});
