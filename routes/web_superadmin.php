<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\VerifyCentralDomain;
use App\Modules\SuperAdmin\Presentation\Controllers\Web\DashboardController;
use App\Modules\SuperAdmin\Presentation\Controllers\Web\SchoolController;

/*
|--------------------------------------------------------------------------
| Super Admin Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your Super Admin dashboard.
| These routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group.
|
*/

Route::middleware(['web', 'auth', 'role:super-admin', VerifyCentralDomain::class])->prefix('superadmin')->name('superadmin.')->group(function () {
    
    // Dashboard Analytics (Control Tower)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // School Management
    Route::get('schools/status', [SchoolController::class, 'status'])->name('schools.status');
    Route::post('schools/status', [SchoolController::class, 'updateStatus'])->name('schools.status.update');
    Route::post('schools/{school}/impersonate', [\App\Modules\SuperAdmin\Presentation\Controllers\Web\ImpersonationController::class, 'impersonate'])->name('schools.impersonate');
    Route::resource('schools', SchoolController::class);

    // Subscription Plans Management
    Route::resource('plans', \App\Modules\SuperAdmin\Presentation\Controllers\Web\PlanController::class);

    // Active Subscriptions Management
    Route::resource('subscriptions', \App\Modules\SuperAdmin\Presentation\Controllers\Web\SubscriptionController::class)->only(['index', 'show', 'update']);

    // Coupons
    Route::resource('coupons', \App\Modules\SuperAdmin\Presentation\Controllers\Web\CouponController::class)->except(['show']);

    // Invoices and Billing
    Route::resource('invoices', \App\Modules\SuperAdmin\Presentation\Controllers\Web\InvoiceController::class)->only(['index', 'show']);
    Route::post('invoices/{invoice}/mark-paid', [\App\Modules\SuperAdmin\Presentation\Controllers\Web\InvoiceController::class, 'markAsPaid'])->name('invoices.mark-paid');
    Route::get('invoices/{invoice}/download', [\App\Modules\SuperAdmin\Presentation\Controllers\Web\InvoiceController::class, 'download'])->name('invoices.download');

    // Modules Management (Global Toggles & Add-on config)
    Route::resource('modules', \App\Modules\SuperAdmin\Presentation\Controllers\Web\ModuleController::class)->except(['create', 'store', 'show', 'destroy']);

    // Role & Staff Management (Internal SuperAdmin Portal RBAC)
    Route::resource('staff', \App\Modules\SuperAdmin\Presentation\Controllers\Web\StaffController::class);

    // ----------------------------------------------------------------------
    // Placeholder Routes for Upcoming Features (UI Skeleton)
    // ----------------------------------------------------------------------
    $placeholders = [
        'modules.store' => 'Add-on Store',
        'roles.matrix' => 'Permission Matrix',
        'leads.index' => 'Sales & CRM',
        'tickets.index' => 'Support Tickets',
        'communication.index' => 'Communication System',
        'finance.reports' => 'Financial Reports',
        'localization.index' => 'Localization Settings',
        'infrastructure.monitoring' => 'Server Monitoring',
        'security.center' => 'Security Center',
        'settings.index' => 'Global System Config',
        'api.webhooks' => 'API & Webhooks',
        'logs.system' => 'System Audit Logs',
        'developer.tools' => 'Developer Tools',
    ];

    foreach ($placeholders as $route => $name) {
        Route::get('/' . str_replace('.', '/', $route), function () use ($name) {
            return view('superadmin.placeholder', ['featureName' => $name]);
        })->name($route);
    }
});
