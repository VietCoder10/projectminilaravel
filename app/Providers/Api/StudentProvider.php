<?php

namespace App\Providers\Api;

use App\Domain\Auth\Domain\Repository\StudentInterface;
use App\Domain\Auth\Infratructure\StudentRepository;
use Illuminate\Support\ServiceProvider;

class StudentProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
        $this->app->bind(StudentInterface::class, StudentRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
