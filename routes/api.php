<?php

use App\Modules\Auth\Controllers\LoginController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [LoginController::class, 'apiLogin']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::prefix('super-admin')->group(function () {
        Route::get('/dashboard/analytics', [\App\Modules\Dashboard\Controllers\DashboardController::class, 'apiAnalytics']);
        Route::put('schools/{school}/suspend', [\App\Modules\SuperAdmin\Presentation\Controllers\Web\SchoolController::class, 'destroy']);
        Route::put('schools/{school}/reset-password', [\App\Modules\SuperAdmin\Presentation\Controllers\Web\SchoolController::class, 'update']);
        Route::post('schools/{school}/force-logout', [\App\Modules\SuperAdmin\Presentation\Controllers\Web\SchoolController::class, 'index']);
        Route::apiResource('schools', \App\Modules\SuperAdmin\Presentation\Controllers\Web\SchoolController::class);
        Route::apiResource('plans', \App\Modules\SuperAdmin\Presentation\Controllers\Web\PlanController::class);
        Route::apiResource('subscriptions', \App\Modules\SuperAdmin\Presentation\Controllers\Web\SubscriptionController::class);
        Route::apiResource('modules', \App\Modules\SuperAdmin\Presentation\Controllers\Web\ModuleController::class);
    });

    // Student Module (names prefixed with 'api.' to avoid conflict with web route 'students.index')
    Route::apiResource('students', \App\Modules\Student\Controllers\StudentController::class)
        ->names([
            'index'   => 'api.students.index',
            'store'   => 'api.students.store',
            'show'    => 'api.students.show',
            'update'  => 'api.students.update',
            'destroy' => 'api.students.destroy',
        ]);

    // Fees Module
    Route::prefix('fees')->group(function () {
        Route::apiResource('structures', \App\Modules\Fees\Controllers\FeeController::class);
        Route::post('allocations', [\App\Modules\Fees\Controllers\FeeController::class, 'storeAllocation']);
        Route::apiResource('collections', \App\Modules\Fees\Controllers\PaymentController::class);
    });

    // Reports Module
    Route::prefix('reports')->group(function () {
        Route::get('fees', [\App\Modules\Reports\Controllers\ReportController::class, 'feeReport']);
        Route::get('attendance', [\App\Modules\Reports\Controllers\ReportController::class, 'attendanceReport']);
        Route::get('results', [\App\Modules\Reports\Controllers\ReportController::class, 'resultReport']);
    });
});
