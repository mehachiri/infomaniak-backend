<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Usage in routes: ->middleware('feature:bookmarks')
 *
 * Answers 404 when config("features.bookmarks") is false. This is the ONLY place
 * that knows about the flag: the feature code itself never checks it.
 */
class EnsureFeatureIsEnabled
{
    public function handle(Request $request, Closure $next, string $feature): Response
    {
        abort_unless(config("features.{$feature}", false), Response::HTTP_NOT_FOUND);

        return $next($request);
    }
}
