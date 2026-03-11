<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Jalur default setelah login / redirect home
     *
     * @var string
     */
    public const HOME = '/penggajian'; // diarahkan ke halaman penggajian

    /**
     * Daftar binding model namespace
     *
     * @var string|null
     */
    // protected $namespace = 'App\\Http\\Controllers';

    /**
     * Daftar route aplikasi
     */
    public function boot(): void
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            // Route web
            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            // Route API
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));
        });
    }

    /**
     * Atur rate limiting untuk API
     */
    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
