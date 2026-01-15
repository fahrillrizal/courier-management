<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\CourierRepository;
use App\Repositories\CourierRepositoryInterface;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            CourierRepositoryInterface::class,
            CourierRepository::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
