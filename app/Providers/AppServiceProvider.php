<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureRateLimiting();
    }

    /**
     * "movies" rate limiter used by the "throttle:movies" middleware.
     * Guests are identified by their IP, logged-in users by their id.
     */
    private function configureRateLimiting(): void
    {
        RateLimiter::for('movies', function (Request $request) {
            return Limit::perMinute(config('movies.rate_limit', 30))
                ->by($request->user()?->id ?: $request->ip());
        });
    }
}
