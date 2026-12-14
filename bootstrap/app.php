<?php

use App\Http\Controllers\HealthController;
use App\Http\Middleware\EnsureFeatureIsEnabled;
use App\Http\Middleware\LogRequest;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            // Registered outside the "web" group: no session/cookies needed to check health.
            Route::get('/health', HealthController::class);
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Short name usable in routes: ->middleware('feature:bookmarks')
        $middleware->alias([
            'feature' => EnsureFeatureIsEnabled::class,
        ]);

        // This is an API: there is no login page to redirect guests to.
        // Returning null lets the exception handler answer "401 Unauthenticated" in JSON.
        $middleware->redirectGuestsTo(fn () => null);

        // Structured log line + request id for every API call.
        $middleware->api(append: [LogRequest::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Always answer JSON on the API (e.g. 401 instead of a redirect to a login page).
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson()
        );
    })
    ->create();
