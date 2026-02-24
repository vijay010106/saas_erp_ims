<?php

namespace App\Modules\Student\Providers;

use Illuminate\Support\ServiceProvider;
use App\Modules\Student\Application\Services\StudentService;
use App\Modules\Student\Infrastructure\Repositories\StudentRepository;
use App\Modules\Student\Infrastructure\Repositories\StudentRepositoryInterface;

class StudentServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(StudentRepositoryInterface::class, StudentRepository::class);
        $this->app->bind(StudentService::class, function ($app) {
            return new StudentService($app->make(StudentRepositoryInterface::class));
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
