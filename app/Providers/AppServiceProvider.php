<?php

namespace App\Providers;

use App\Services\DatabaseConnectionManager;
use Illuminate\Database\DatabaseManager;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\Sanctum;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        // Keep the database schema strictly aligned with the approved ERD
        // (no unused personal_access_tokens table).
        Sanctum::ignoreMigrations();

        // Register DatabaseConnectionManager as a shared Singleton in Laravel's
        // Service Container, delegating to Laravel's built-in DatabaseManager.
        $this->app->singleton(DatabaseConnectionManager::class, function ($app) {
            return new DatabaseConnectionManager($app->make(DatabaseManager::class));
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();
    }
}
