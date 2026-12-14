<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Runs BEFORE the /stuck-in-the-middle route and adds the header the route expects.
 */
class StuckInTheMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->headers->set('X-Stuck-In-The-Middle', 'no');

        // Hand the (modified) request to the next layer: the route itself.
        return $next($request);
    }
}
