<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')
                ->group(base_path('routes/web_superadmin.php'));
            
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api_v1.php'));

            Route::middleware('api')
                ->prefix('api/v1/superadmin')
                ->group(base_path('routes/api_superadmin.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
            \App\Http\Middleware\TenantMiddleware::class,
            \App\Http\Middleware\XssSanitization::class,
            \App\Http\Middleware\SchoolActivityLogMiddleware::class,
        ]);
        
        $middleware->api(append: [
            \App\Http\Middleware\TenantMiddleware::class,
            \App\Http\Middleware\XssSanitization::class,
            \App\Http\Middleware\SchoolActivityLogMiddleware::class,
        ]);
        
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
            'tenant.feature' => \App\Http\Middleware\TenantFeatureMiddleware::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'stripe/*',
        ]);

        $middleware->redirectTo(
            guests: function ($request) {
                return route('login');
            },
            users: function ($request) {
                return auth()->user()->isSuperAdmin() ? '/central/dashboard' : '/dashboard';
            }
        );
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
