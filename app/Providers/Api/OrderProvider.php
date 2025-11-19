<?php

namespace App\Providers\Api;

use App\Domain\Auth\Domain\Repository\OrderInterface;
use App\Domain\Auth\Infratructure\OrderRepository;
use Illuminate\Support\ServiceProvider;

class OrderProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
        $this->app->bind(OrderInterface::class, OrderRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
