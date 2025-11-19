<?php

namespace App\Providers;

use App\Domain\Auth\Domain\Repository\UserInterface;
use App\Domain\Auth\Infratructure\UserRepository;
use Illuminate\Support\ServiceProvider;

class AdminProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
        $this->app->bind(UserInterface::class, UserRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
