<?php

use App\Modules\Auth\Controllers\ForgotPasswordController;
use App\Modules\Auth\Controllers\LoginController;
use App\Modules\Auth\Controllers\RegistrationController;
use App\Modules\Auth\Controllers\ResetPasswordController;
use App\Modules\Auth\Controllers\VerificationController;
use App\Modules\Dashboard\Controllers\DashboardController;
use App\Modules\Dashboard\Controllers\DashboardController as TenantDashboardController;
use App\Modules\Academics\Presentation\Controllers\Web\AcademicController;
use App\Modules\Student\Controllers\StudentController as TenantStudentController;
use App\Modules\Fees\Controllers\FeeController as TenantFeeController;
use App\Modules\Fees\Controllers\PaymentController as TenantPaymentController;
use App\Modules\Exam\Presentation\Controllers\Web\ExamController;
use App\Modules\Reporting\Presentation\Controllers\Web\ReportController;
use App\Modules\Reports\Controllers\ReportController as TenantLegacyReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isSuperAdmin() ? redirect('/central/dashboard') : redirect('/dashboard');
    }
    return redirect('/login');
});

// ── Language / Locale Routes ──────────────────────────────────────────────────
Route::group(['prefix' => 'language', 'as' => 'language.'], function () {
    $ctrl = \App\Modules\Language\Controllers\LanguageController::class;
    Route::get('/',                  [$ctrl, 'index'])->name('index');
    Route::post('/switch',           [$ctrl, 'switch'])->name('switch');
    Route::post('/save-custom',      [$ctrl, 'saveCustom'])->name('save_custom');
    Route::get('/export/{locale}',   [$ctrl, 'export'])->name('export');
    Route::post('/import/{locale}',  [$ctrl, 'import'])->name('import');
    Route::post('/delete-custom',    [$ctrl, 'deleteCustom'])->name('delete_custom');
});

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Registration Routes
Route::get('/register', [RegistrationController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegistrationController::class, 'register']);

// Password Reset Routes
Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

// Email Verification Routes
Route::middleware('auth')->group(function () {
    Route::get('email/verify', [VerificationController::class, 'show'])->name('verification.notice');
    Route::get('email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->name('verification.verify');
    Route::post('email/resend', [VerificationController::class, 'resend'])->name('verification.resend');
});

// Consolidated Authenticated Routes (verified removed — SaaS admin users bypass email verification)
Route::middleware(['auth'])->group(function () {
    // Dashboards
    Route::get('/central/dashboard', [DashboardController::class, 'index'])->name('central.dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('school.dashboard');

    // Super Admin Impersonation Exit
    Route::post('/stop-impersonating', [\App\Modules\SuperAdmin\Presentation\Controllers\Web\ImpersonationController::class, 'stopImpersonating'])->name('impersonate.stop');

    // Academics - Full CRUD
    Route::prefix('academics')->name('school.academics.')->group(function () {
        // Classes
        Route::get('/classes', [\App\Modules\Academics\Presentation\Controllers\Web\ClassController::class, 'index'])->name('classes.index');
        Route::post('/classes', [\App\Modules\Academics\Presentation\Controllers\Web\ClassController::class, 'store'])->name('classes.store');
        Route::put('/classes/{id}', [\App\Modules\Academics\Presentation\Controllers\Web\ClassController::class, 'update'])->name('classes.update');
        Route::delete('/classes/{id}', [\App\Modules\Academics\Presentation\Controllers\Web\ClassController::class, 'destroy'])->name('classes.destroy');

        // Sections
        Route::get('/sections', [\App\Modules\Academics\Presentation\Controllers\Web\SectionController::class, 'index'])->name('sections.index');
        Route::post('/sections', [\App\Modules\Academics\Presentation\Controllers\Web\SectionController::class, 'store'])->name('sections.store');
        Route::put('/sections/{id}', [\App\Modules\Academics\Presentation\Controllers\Web\SectionController::class, 'update'])->name('sections.update');
        Route::delete('/sections/{id}', [\App\Modules\Academics\Presentation\Controllers\Web\SectionController::class, 'destroy'])->name('sections.destroy');

        // Subjects
        Route::get('/subjects', [\App\Modules\Academics\Presentation\Controllers\Web\AcademicController::class, 'subjects'])->name('subjects.index');
        Route::post('/subjects', [\App\Modules\Academics\Presentation\Controllers\Web\AcademicController::class, 'storeSubject'])->name('subjects.store');
        Route::put('/subjects/{id}', [\App\Modules\Academics\Presentation\Controllers\Web\AcademicController::class, 'updateSubject'])->name('subjects.update');
        Route::delete('/subjects/{id}', [\App\Modules\Academics\Presentation\Controllers\Web\AcademicController::class, 'destroySubject'])->name('subjects.destroy');
        Route::post('/subjects/assign-class', [\App\Modules\Academics\Presentation\Controllers\Web\AcademicController::class, 'assignToClass'])->name('subjects.assign_class');

        // Timetable & Periods
        Route::get('/periods', [\App\Modules\Academics\Presentation\Controllers\Web\AcademicController::class, 'periods'])->name('periods.index');
        Route::post('/periods', [\App\Modules\Academics\Presentation\Controllers\Web\AcademicController::class, 'storePeriod'])->name('periods.store');
        Route::delete('/periods/{id}', [\App\Modules\Academics\Presentation\Controllers\Web\AcademicController::class, 'destroyPeriod'])->name('periods.destroy');

        Route::get('/timetable', [\App\Modules\Academics\Presentation\Controllers\Web\AcademicController::class, 'timetable'])->name('timetable.index');
        Route::post('/timetable', [\App\Modules\Academics\Presentation\Controllers\Web\AcademicController::class, 'storeTimetable'])->name('timetable.store');
        Route::delete('/timetable/{id}', [\App\Modules\Academics\Presentation\Controllers\Web\AcademicController::class, 'destroyTimetable'])->name('timetable.destroy');
        Route::get('/timetable/api/slots', [\App\Modules\Academics\Presentation\Controllers\Web\AcademicController::class, 'getTimetableSlots'])->name('timetable.slots');

        // Academic Years
        Route::get('/years', [\App\Modules\Academics\Presentation\Controllers\Web\AcademicYearController::class, 'index'])->name('years.index');
        Route::post('/years', [\App\Modules\Academics\Presentation\Controllers\Web\AcademicYearController::class, 'store'])->name('years.store');
        Route::put('/years/{id}', [\App\Modules\Academics\Presentation\Controllers\Web\AcademicYearController::class, 'update'])->name('years.update');
        Route::post('/years/{id}/activate', [\App\Modules\Academics\Presentation\Controllers\Web\AcademicYearController::class, 'activate'])->name('years.activate');
        Route::post('/years/{id}/archive', [\App\Modules\Academics\Presentation\Controllers\Web\AcademicYearController::class, 'archive'])->name('years.archive');
        Route::post('/years/promote', [\App\Modules\Academics\Presentation\Controllers\Web\AcademicYearController::class, 'promote'])->name('years.promote');
    });

    // Students
    Route::resource('students', \App\Modules\Student\Controllers\StudentController::class);
    // Extra student routes
    Route::prefix('students')->name('students.')->group(function () {
        Route::get('/api/sections/{class_id}', [\App\Modules\Student\Controllers\StudentController::class, 'sectionsByClass'])->name('sections_by_class');
        Route::get('/{id}/id-card', [\App\Modules\Student\Controllers\StudentController::class, 'idCard'])->name('id_card');
        Route::post('/{id}/documents', [\App\Modules\Student\Controllers\StudentController::class, 'uploadDocument'])->name('upload_document');
        Route::delete('/documents/{doc_id}', [\App\Modules\Student\Controllers\StudentController::class, 'deleteDocument'])->name('delete_document');
        Route::post('/{id}/promote', [\App\Modules\Student\Controllers\StudentController::class, 'promote'])->name('promote');
    });
    Route::get('/student-promotion', [\App\Modules\Student\Controllers\StudentController::class, 'promotionIndex'])->name('students.promotion');

    // ── Attendance Module ──────────────────────────────────────────────────
    Route::prefix('attendance')->name('attendance.')->group(function () {
        $ctrl = \App\Http\Controllers\Tenant\AttendanceController::class;
        Route::get('/',             [$ctrl, 'index'])->name('index');
        Route::post('/save',        [$ctrl, 'save'])->name('save');
        Route::get('/report',       [$ctrl, 'report'])->name('report');
        Route::get('/leaves',       [$ctrl, 'leaves'])->name('leaves');
        Route::post('/leaves',      [$ctrl, 'storeLeave'])->name('leaves.store');
        Route::post('/leaves/{id}/approve', [$ctrl, 'approveLeave'])->name('leaves.approve');
        Route::post('/leaves/{id}/reject',  [$ctrl, 'rejectLeave'])->name('leaves.reject');
        Route::get('/qr',           [$ctrl, 'qrPage'])->name('qr');
        Route::post('/qr/scan',     [$ctrl, 'qrScan'])->name('qr.scan');
        Route::get('/biometric',    [$ctrl, 'biometricPage'])->name('biometric');
        Route::post('/sms-alerts',  [$ctrl, 'sendSmsAlerts'])->name('sms_alerts');
        Route::get('/sections/{class_id}', [$ctrl, 'sectionsByClass'])->name('sections_by_class');
    });
    // Biometric webhook (no CSRF, separate middleware)
    Route::post('/api/attendance/biometric', [\App\Http\Controllers\Tenant\AttendanceController::class, 'biometricWebhook'])
        ->name('attendance.biometric.webhook')->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);

    // ── Fee Management Module ─────────────────────────────────────────────
    Route::prefix('fees')->name('fees.')->group(function () {
        $ctrl = \App\Modules\Fees\Controllers\FeeController::class;

        // Fee Structure (Masters)
        Route::get('structures',           [$ctrl, 'index'])->name('structures.index');
        Route::post('structures',          [$ctrl, 'storeMaster'])->name('structures.store');
        Route::put('structures/{id}',      [$ctrl, 'updateMaster'])->name('structures.update');
        Route::delete('structures/{id}',   [$ctrl, 'destroyMaster'])->name('structures.destroy');

        // Fee Types
        Route::get('types',                [$ctrl, 'feeTypes'])->name('types.index');
        Route::post('types',               [$ctrl, 'storeFeeType'])->name('types.store');
        Route::delete('types/{id}',        [$ctrl, 'destroyFeeType'])->name('types.destroy');

        // Scholarships
        Route::get('scholarships',         [$ctrl, 'scholarships'])->name('scholarships.index');
        Route::post('scholarships',        [$ctrl, 'storeScholarship'])->name('scholarships.store');
        Route::delete('scholarships/{id}', [$ctrl, 'destroyScholarship'])->name('scholarships.destroy');

        // Allocations
        Route::get('allocations/create',   [$ctrl, 'createAllocation'])->name('allocations.create');
        Route::post('allocations',         [$ctrl, 'storeAllocation'])->name('allocations.store');

        // Collections
        Route::get('collections',          [$ctrl, 'collection'])->name('collections.index');
        Route::post('collections',         [$ctrl, 'collectPayment'])->name('collections.store');
        Route::get('collections/{id}/receipt', [$ctrl, 'receipt'])->name('collections.receipt');

        // Reports
        Route::get('reports/pending',      [$ctrl, 'pendingFees'])->name('reports.pending');
        Route::get('reports/daily',        [$ctrl, 'dailyCollection'])->name('reports.daily');
        Route::get('reports/defaulters',   [$ctrl, 'defaultersList'])->name('reports.defaulters');
    });

    // ── Examination Module ────────────────────────────────────────────────────
    Route::group(['prefix' => 'exams', 'as' => 'school.exams.'], function () {
        $ctrl = \App\Modules\Exam\Presentation\Controllers\Web\ExamController::class;

        // Exam Types
        Route::get('/types',              [$ctrl, 'examTypes'])->name('types');
        Route::post('/types',             [$ctrl, 'storeExamType'])->name('types.store');
        Route::put('/types/{id}',         [$ctrl, 'updateExamType'])->name('types.update');
        Route::delete('/types/{id}',      [$ctrl, 'destroyExamType'])->name('types.destroy');

        // Exams
        Route::get('/',                   [$ctrl, 'index'])->name('index');
        Route::post('/',                  [$ctrl, 'store'])->name('store');
        Route::put('/{id}',               [$ctrl, 'update'])->name('update');
        Route::delete('/{id}',            [$ctrl, 'destroy'])->name('destroy');
        Route::post('/{id}/status',       [$ctrl, 'updateStatus'])->name('status');

        // Exam Schedule
        Route::get('/{id}/schedule',      [$ctrl, 'schedule'])->name('schedule');
        Route::post('/{id}/schedule',     [$ctrl, 'storeSchedule'])->name('schedule.store');
        Route::delete('/schedule/{id}',   [$ctrl, 'destroySchedule'])->name('schedule.destroy');

        // Marks Entry
        Route::get('/marks-entry',        [$ctrl, 'marksEntry'])->name('marks_entry');
        Route::post('/marks-entry/save',  [$ctrl, 'saveMarks'])->name('marks.save');

        // Grading System
        Route::get('/grading',            [$ctrl, 'grading'])->name('grading');
        Route::post('/grading',           [$ctrl, 'storeGrade'])->name('grading.store');
        Route::put('/grading/{id}',       [$ctrl, 'updateGrade'])->name('grading.update');
        Route::delete('/grading/{id}',    [$ctrl, 'destroyGrade'])->name('grading.destroy');
        Route::post('/grading/cbse-import', [$ctrl, 'importCbseGrades'])->name('grading.cbse');

        // Results
        Route::get('/results',            [$ctrl, 'results'])->name('results');
        Route::post('/{id}/publish',      [$ctrl, 'publishResult'])->name('publish');

        // Report Card
        Route::get('/report-card/{student_id}', [$ctrl, 'reportCard'])->name('report_card');
    });

    // ── HR & Staff Management ─────────────────────────────────────────────────
    Route::group(['prefix' => 'hr', 'as' => 'hr.'], function () {
        $ctrl = \App\Modules\HR\Controllers\HRController::class;

        // Staff Profiles
        Route::get('/staff',                   [$ctrl, 'staffIndex'])->name('staff.index');
        Route::get('/staff/create',            [$ctrl, 'staffCreate'])->name('staff.create');
        Route::post('/staff',                  [$ctrl, 'staffStore'])->name('staff.store');
        Route::get('/staff/{id}',              [$ctrl, 'staffShow'])->name('staff.show');
        Route::get('/staff/{id}/edit',         [$ctrl, 'staffEdit'])->name('staff.edit');
        Route::put('/staff/{id}',              [$ctrl, 'staffUpdate'])->name('staff.update');
        Route::delete('/staff/{id}',           [$ctrl, 'staffDestroy'])->name('staff.destroy');

        // Salary Components
        Route::get('/salary/components',       [$ctrl, 'salaryComponents'])->name('salary.components');
        Route::post('/salary/components',      [$ctrl, 'storeComponent'])->name('salary.components.store');
        Route::delete('/salary/components/{id}',[$ctrl,'destroyComponent'])->name('salary.components.destroy');

        // Salary Structure
        Route::get('/salary/structure/{staffId}',  [$ctrl, 'staffSalaryStructure'])->name('salary.structure');
        Route::post('/salary/structure/{staffId}',  [$ctrl, 'saveStructure'])->name('salary.structure.save');

        // Payroll
        Route::get('/payroll',                 [$ctrl, 'payroll'])->name('payroll');
        Route::post('/payroll/generate',       [$ctrl, 'generatePayroll'])->name('payroll.generate');
        Route::post('/payroll/{id}/paid',      [$ctrl, 'markPaid'])->name('payroll.paid');
        Route::get('/payroll/{id}/payslip',    [$ctrl, 'payslip'])->name('payroll.payslip');

        // Attendance
        Route::get('/attendance',              [$ctrl, 'attendance'])->name('attendance');
        Route::post('/attendance',             [$ctrl, 'saveAttendance'])->name('attendance.save');

        // Leave Management
        Route::get('/leaves',                  [$ctrl, 'leaves'])->name('leaves');
        Route::post('/leaves/apply',           [$ctrl, 'applyLeave'])->name('leaves.apply');
        Route::post('/leaves/{id}/approve',    [$ctrl, 'approveLeave'])->name('leaves.approve');
        Route::post('/leaves/{id}/reject',     [$ctrl, 'rejectLeave'])->name('leaves.reject');

        // Performance Reviews
        Route::get('/performance',             [$ctrl, 'performance'])->name('performance');
        Route::post('/performance',            [$ctrl, 'storeReview'])->name('performance.store');
        Route::delete('/performance/{id}',     [$ctrl, 'destroyReview'])->name('performance.destroy');
    });

    // ── Homework & Assignments ────────────────────────────────────────────────
    Route::group(['prefix' => 'homework', 'as' => 'homework.'], function () {
        $ctrl = \App\Modules\Homework\Controllers\HomeworkController::class;

        // CRUD
        Route::get('/',                           [$ctrl, 'index'])->name('index');
        Route::get('/create',                     [$ctrl, 'create'])->name('create');
        Route::post('/',                          [$ctrl, 'store'])->name('store');
        Route::get('/{id}',                       [$ctrl, 'show'])->name('show');
        Route::get('/{id}/edit',                  [$ctrl, 'edit'])->name('edit');
        Route::put('/{id}',                       [$ctrl, 'update'])->name('update');
        Route::delete('/{id}',                    [$ctrl, 'destroy'])->name('destroy');
        Route::post('/{id}/status',               [$ctrl, 'updateStatus'])->name('status');

        // Attachments
        Route::delete('/attachment/{id}',         [$ctrl, 'deleteAttachment'])->name('attachment.delete');

        // Submissions
        Route::get('/submissions/all',            [$ctrl, 'submissions'])->name('submissions');
        Route::get('/{homeworkId}/submit/{studentId}',  [$ctrl, 'submitForm'])->name('submit_form');
        Route::post('/{homeworkId}/submit/{studentId}', [$ctrl, 'submitHomework'])->name('submit');
        Route::post('/grade/{submissionId}',      [$ctrl, 'gradeSubmission'])->name('grade');
        Route::post('/{homeworkId}/bulk-grade',   [$ctrl, 'bulkGrade'])->name('bulk_grade');
    });

    // Reporting
    Route::group(['prefix' => 'reports'], function () {
        Route::get('/student/{student}/id-card', [ReportController::class, 'idCard'])->name('school.reports.id_card');
        Route::get('/student/{student}/report-card', [ReportController::class, 'reportCard'])->name('school.reports.report_card');
        
        // Legacy/Generic Reports (Matching sidebar 'reports.' names)
        Route::get('attendance', [TenantLegacyReportController::class, 'attendanceReport'])->name('reports.attendance');
        Route::get('fees', [TenantLegacyReportController::class, 'feeReport'])->name('reports.fees');
        Route::get('results', [TenantLegacyReportController::class, 'resultReport'])->name('reports.results');
    });

    // ── Analytics & Reports ───────────────────────────────────────────────────
    Route::group(['prefix' => 'analytics', 'as' => 'analytics.'], function () {
        $ctrl = \App\Modules\Reporting\Controllers\AnalyticsController::class;
        Route::get('/',           [$ctrl, 'index'])->name('index');
        Route::get('/academic',   [$ctrl, 'academic'])->name('academic');
        Route::get('/fees',       [$ctrl, 'fees'])->name('fees');
        Route::get('/attendance', [$ctrl, 'attendance'])->name('attendance');
        Route::get('/teachers',   [$ctrl, 'teachers'])->name('teachers');
        Route::get('/expenses',   [$ctrl, 'expenses'])->name('expenses');
    });

    // ── Event & Calendar ────────────────────────────────────────────────────────

    Route::group(['prefix' => 'events', 'as' => 'events.'], function () {
        $ctrl = \App\Modules\Events\Controllers\EventController::class;

        // Calendar
        Route::get('/calendar',         [$ctrl, 'calendar'])->name('calendar');
        Route::get('/calendar/events',  [$ctrl, 'calendarEvents'])->name('calendar_events');

        // Holiday list
        Route::get('/holidays',         [$ctrl, 'holidays'])->name('holidays');

        // Events CRUD
        Route::get('/',                 [$ctrl, 'index'])->name('index');
        Route::get('/create',           [$ctrl, 'create'])->name('create');
        Route::post('/',                [$ctrl, 'store'])->name('store');
        Route::get('/{id}',             [$ctrl, 'show'])->name('show');
        Route::get('/{id}/edit',        [$ctrl, 'edit'])->name('edit');
        Route::put('/{id}',             [$ctrl, 'update'])->name('update');
        Route::delete('/{id}',          [$ctrl, 'destroy'])->name('destroy');

        // Photo Gallery
        Route::get('/gallery',                     [$ctrl, 'gallery'])->name('gallery');
        Route::post('/gallery/upload',             [$ctrl, 'uploadPhotos'])->name('photo.upload');
        Route::delete('/gallery/photo/{id}',       [$ctrl, 'deletePhoto'])->name('photo.delete');
        Route::post('/gallery/photo/{id}/cover',   [$ctrl, 'setCover'])->name('photo.cover');

        // Notice Board
        Route::get('/notices',                     [$ctrl, 'notices'])->name('notices');
        Route::get('/notices/create',              [$ctrl, 'createNotice'])->name('notices.create');
        Route::post('/notices',                    [$ctrl, 'storeNotice'])->name('notices.store');
        Route::get('/notices/{id}/edit',           [$ctrl, 'editNotice'])->name('notices.edit');
        Route::put('/notices/{id}',                [$ctrl, 'updateNotice'])->name('notices.update');
        Route::delete('/notices/{id}',             [$ctrl, 'destroyNotice'])->name('notices.destroy');
    });

    // ── Security Layer ───────────────────────────────────────────────────────────
    Route::group(['prefix' => 'security', 'as' => 'security.'], function () {
        $ctrl = \App\Modules\Security\Controllers\SecurityController::class;

        // Dashboard
        Route::get('/',                       [$ctrl, 'dashboard'])->name('dashboard');

        // Roles & Permissions
        Route::get('/roles',                  [$ctrl, 'roles'])->name('roles');
        Route::post('/roles',                 [$ctrl, 'createRole'])->name('roles.create');
        Route::put('/roles/{id}',             [$ctrl, 'updateRole'])->name('roles.update');
        Route::delete('/roles/{id}',          [$ctrl, 'deleteRole'])->name('roles.delete');

        // Users & Permission Overrides
        Route::get('/users',                  [$ctrl, 'users'])->name('users');
        Route::put('/users/{id}/roles',       [$ctrl, 'updateUserRoles'])->name('users.roles');

        // Login History
        Route::get('/login-history',          [$ctrl, 'loginHistory'])->name('login_history');

        // Activity Log
        Route::get('/activity',               [$ctrl, 'activityLog'])->name('activity_log');

        // IP Restrictions
        Route::get('/ip-restrictions',        [$ctrl, 'ipRestrictions'])->name('ip_restrictions');
        Route::post('/ip-restrictions',       [$ctrl, 'storeIpRestriction'])->name('ip.store');
        Route::delete('/ip-restrictions/{id}', [$ctrl, 'deleteIpRestriction'])->name('ip.delete');
        Route::post('/ip-restrictions/{id}/toggle', [$ctrl, 'toggleIpRestriction'])->name('ip.toggle');

        // Settings
        Route::get('/settings',               [$ctrl, 'settings'])->name('settings');
        Route::post('/settings',              [$ctrl, 'updateSettings'])->name('settings.update');

        // Two-Factor Auth
        Route::get('/2fa',                    [$ctrl, 'twoFactor'])->name('two_factor');
        Route::post('/2fa/enable',            [$ctrl, 'enableTwoFactor'])->name('2fa.enable');
        Route::post('/2fa/disable',           [$ctrl, 'disableTwoFactor'])->name('2fa.disable');
    });

    // ── Accounts Management Module ────────────────────────────────────────────
    Route::group(['prefix' => 'accounts', 'as' => 'accounts.'], function () {
        $ctrl = \App\Modules\Accounts\Controllers\AccountsController::class;

        // Dashboard overview
        Route::get('/',                        [$ctrl, 'dashboard'])->name('dashboard');

        // Chart of Accounts (Account Heads)
        Route::get('/heads',                   [$ctrl, 'heads'])->name('heads.index');
        Route::post('/heads',                  [$ctrl, 'storeHead'])->name('heads.store');
        Route::put('/heads/{id}',              [$ctrl, 'updateHead'])->name('heads.update');
        Route::delete('/heads/{id}',           [$ctrl, 'destroyHead'])->name('heads.destroy');

        // Income
        Route::get('/income',                  [$ctrl, 'income'])->name('income.index');
        Route::post('/income',                 [$ctrl, 'storeIncome'])->name('income.store');
        Route::get('/income/{id}',             [$ctrl, 'showIncome'])->name('income.show');
        Route::put('/income/{id}',             [$ctrl, 'updateIncome'])->name('income.update');
        Route::delete('/income/{id}',          [$ctrl, 'destroyIncome'])->name('income.destroy');

        // Expense
        Route::get('/expense',                 [$ctrl, 'expense'])->name('expense.index');
        Route::post('/expense',                [$ctrl, 'storeExpense'])->name('expense.store');
        Route::get('/expense/{id}',            [$ctrl, 'showExpense'])->name('expense.show');
        Route::put('/expense/{id}',            [$ctrl, 'updateExpense'])->name('expense.update');
        Route::delete('/expense/{id}',         [$ctrl, 'destroyExpense'])->name('expense.destroy');

        // Ledger (General Ledger)
        Route::get('/ledger',                  [$ctrl, 'ledger'])->name('ledger');

        // Budget vs Actual
        Route::get('/budget',                  [$ctrl, 'budget'])->name('budget.index');
        Route::post('/budget',                 [$ctrl, 'storeBudget'])->name('budget.store');
        Route::put('/budget/{id}',             [$ctrl, 'updateBudget'])->name('budget.update');
        Route::delete('/budget/{id}',          [$ctrl, 'destroyBudget'])->name('budget.destroy');

        // Reports
        Route::get('/gst-report',              [$ctrl, 'gstReport'])->name('gst_report');
        Route::get('/balance-sheet',           [$ctrl, 'balanceSheet'])->name('balance_sheet');
    });

    // School Settings
    Route::group(['prefix' => 'settings'], function () {
        Route::get('/', [\App\Modules\School\Controllers\SettingsController::class, 'index'])->name('school.settings.index');
        Route::post('/profile', [\App\Modules\School\Controllers\SettingsController::class, 'updateProfile'])->name('school.settings.profile.update');
        Route::post('/update', [\App\Modules\School\Controllers\SettingsController::class, 'updateSettings'])->name('school.settings.update');
    });
});
