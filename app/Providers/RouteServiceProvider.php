<?php

namespace App\Providers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Fallback home path when no role-specific dashboard applies.
     *
     * @var string
     */
    public const HOME = '/';

    /**
     * Resolve the named dashboard route appropriate for an authenticated user's role.
     */
    public static function dashboardRouteFor(?User $user): string
    {
        return match ($user?->role?->name) {
            Role::NAME_ADMIN => 'admin.dashboard',
            Role::NAME_DONOR => 'donor.dashboard',
            Role::NAME_BBC => 'bbc.dashboard',
            default => 'public.home',
        };
    }

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }

    /**
     * Configure the rate limiters for the application.
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
