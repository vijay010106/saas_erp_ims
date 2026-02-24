<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API V1 Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::prefix('v1')->name('api.v1.')->group(function () {
    
    // Public Routes
    Route::post('/login', [\App\Modules\Auth\Controllers\Api\V1\AuthController::class, 'login'])->name('login');
    Route::post('/forgot-password', [\App\Modules\Auth\Controllers\Api\V1\AuthController::class, 'forgotPassword'])->name('password.email');

    // Protected Routes (Sanctum SPA/Token)
    Route::middleware('auth:sanctum')->group(function () {
        
        // Auth User Info
        Route::get('/user', [\App\Modules\Auth\Controllers\Api\V1\AuthController::class, 'user'])->name('user');
        Route::post('/logout', [\App\Modules\Auth\Controllers\Api\V1\AuthController::class, 'logout'])->name('logout');
        
        // Super Admin / Tenant Management Routes
        Route::apiResource('schools', \App\Modules\SuperAdmin\Presentation\Controllers\Api\V1\SchoolController::class);
        
        // Core DDD Module Routes
        Route::apiResource('students', \App\Modules\Student\Controllers\StudentController::class);
        Route::apiResource('staff', \App\Modules\Staff\Controllers\Api\V1\StaffController::class);
        
        Route::prefix('academics')->group(function () {
            Route::get('classes', [\App\Modules\Academics\Presentation\Controllers\Api\V1\AcademicsController::class, 'indexClasses']);
            Route::post('classes', [\App\Modules\Academics\Presentation\Controllers\Api\V1\AcademicsController::class, 'storeClass']);
            Route::get('classes/{id}', [\App\Modules\Academics\Presentation\Controllers\Api\V1\AcademicsController::class, 'showClass']);
            Route::delete('classes/{id}', [\App\Modules\Academics\Presentation\Controllers\Api\V1\AcademicsController::class, 'destroyClass']);

            Route::get('sections', [\App\Modules\Academics\Presentation\Controllers\Api\V1\AcademicsController::class, 'indexSections']);
            Route::post('sections', [\App\Modules\Academics\Presentation\Controllers\Api\V1\AcademicsController::class, 'storeSection']);
            Route::delete('sections/{id}', [\App\Modules\Academics\Presentation\Controllers\Api\V1\AcademicsController::class, 'destroySection']);
        });

        // Feature-Gated Routes (SaaS Subscription Check)
        Route::middleware('tenant.feature:fees')->prefix('fees')->group(function () {
            Route::post('payments', [\App\Modules\Fees\Controllers\Api\V1\PaymentController::class, 'store']);
            Route::get('payments/student/{studentId}', [\App\Modules\Fees\Controllers\Api\V1\PaymentController::class, 'getStudentHistory']);
        });

    });

});
