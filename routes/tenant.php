<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
|
| Here you can register the tenant routes for your application.
| These routes are loaded by the TenantRouteServiceProvider.
|
| Feel free to customize them however you want. Good luck!
|
*/

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function () {
    /*
    Route::get('/', function () {
        return redirect()->route('school.dashboard');
    });
    */

    // Authentication Routes (Mirrored from Central)
    Route::get('/login', [\App\Modules\Auth\Controllers\LoginController::class, 'showLoginForm'])->name('school.login');
    Route::post('/login', [\App\Modules\Auth\Controllers\LoginController::class, 'login']);
    Route::post('/logout', [\App\Modules\Auth\Controllers\LoginController::class, 'logout'])->name('school.logout');

    // Registration
    Route::get('/register', [\App\Modules\Auth\Controllers\RegistrationController::class, 'showRegistrationForm'])->name('school.register');
    Route::post('/register', [\App\Modules\Auth\Controllers\RegistrationController::class, 'register']);

    // Password Reset
    Route::get('password/reset', [\App\Modules\Auth\Controllers\ForgotPasswordController::class, 'showLinkRequestForm'])->name('school.password.request');
    Route::post('password/email', [\App\Modules\Auth\Controllers\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('school.password.email');
    Route::get('password/reset/{token}', [\App\Modules\Auth\Controllers\ResetPasswordController::class, 'showResetForm'])->name('school.password.reset');
    Route::post('password/reset', [\App\Modules\Auth\Controllers\ResetPasswordController::class, 'reset'])->name('school.password.update');

    // Email Verification
    Route::middleware('auth')->group(function () {
        Route::get('email/verify', [\App\Modules\Auth\Controllers\VerificationController::class, 'show'])->name('school.verification.notice');
        Route::get('email/verify/{id}/{hash}', [\App\Modules\Auth\Controllers\VerificationController::class, 'verify'])->name('school.verification.verify');
        Route::post('email/resend', [\App\Modules\Auth\Controllers\VerificationController::class, 'resend'])->name('school.verification.resend');
    });

    Route::get('/tenant-test', function () {
        return 'This is your multi-tenant application. The id of the current tenant is ' . tenant('id');
    });

    // Dashboard
    Route::get('/dashboard', [\App\Modules\Dashboard\Controllers\DashboardController::class, 'index'])->name('school.dashboard');

    // Academics
    Route::group(['prefix' => 'academics', 'middleware' => ['auth']], function () {
        Route::get('/subjects', [\App\Modules\Academics\Presentation\Controllers\Web\AcademicController::class, 'subjects'])->name('school.academics.subjects');
        Route::get('/periods', [\App\Modules\Academics\Presentation\Controllers\Web\AcademicController::class, 'periods'])->name('school.academics.periods');
        Route::get('/timetable', [\App\Modules\Academics\Presentation\Controllers\Web\AcademicController::class, 'timetable'])->name('school.academics.timetable');
    });

    // Students
    Route::resource('students', \App\Modules\Student\Controllers\StudentController::class)->middleware(['auth']);

    // Fees
    Route::prefix('fees')->name('fees.')->middleware(['auth'])->group(function () {
        Route::resource('structures', \App\Modules\Fees\Controllers\FeeController::class);
        Route::get('allocations/create', [\App\Modules\Fees\Controllers\FeeController::class, 'createAllocation'])->name('allocations.create');
        Route::post('allocations', [\App\Modules\Fees\Controllers\FeeController::class, 'storeAllocation'])->name('allocations.store');
        Route::get('collections', [\App\Modules\Fees\Controllers\PaymentController::class, 'index'])->name('collections.index');
        Route::post('collections', [\App\Modules\Fees\Controllers\PaymentController::class, 'collect'])->name('collections.store');
    });

    // Examination
    Route::group(['prefix' => 'exams', 'middleware' => ['auth']], function () {
        Route::get('/', [\App\Modules\Exam\Presentation\Controllers\Web\ExamController::class, 'index'])->name('school.exams.index');
        Route::get('/grading', [\App\Modules\Exam\Presentation\Controllers\Web\ExamController::class, 'grading'])->name('school.exams.grading');
        Route::get('/marks-entry', [\App\Modules\Exam\Presentation\Controllers\Web\ExamController::class, 'marksEntry'])->name('school.exams.marks_entry');
    });

    // Reporting
    Route::group(['prefix' => 'reports', 'middleware' => ['auth']], function () {
        Route::get('/student/{student}/id-card', [\App\Modules\Reporting\Presentation\Controllers\Web\ReportController::class, 'idCard'])->name('school.reports.id_card');
        Route::get('/student/{student}/report-card', [\App\Modules\Reporting\Presentation\Controllers\Web\ReportController::class, 'reportCard'])->name('school.reports.report_card');
        
        // Legacy/Generic Reports (Ported from Central)
        Route::get('fees', [\App\Modules\Reports\Controllers\ReportController::class, 'feeReport'])->name('reports.fees');
        Route::get('attendance', [\App\Modules\Reports\Controllers\ReportController::class, 'attendanceReport'])->name('reports.attendance');
        Route::get('results', [\App\Modules\Reports\Controllers\ReportController::class, 'resultReport'])->name('reports.results');
    });
});
