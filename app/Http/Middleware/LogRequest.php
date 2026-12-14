<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Structured logging for every API request.
 *
 * 1. Gives each request a unique id (or reuses the X-Request-Id sent by a proxy).
 * 2. Adds that id to EVERY log line written during the request (Log::withContext).
 * 3. Writes one summary line at the end: endpoint, status, duration, user.
 */
class LogRequest
{
    public function handle(Request $request, Closure $next): Response
    {
        $requestId = $request->header('X-Request-Id') ?: (string) Str::uuid();
        $start = microtime(true);

        Log::withContext(['request_id' => $requestId]);

        $response = $next($request);

        Log::info('http_request', [
            'method' => $request->method(),
            'endpoint' => $request->path(),
            'status' => $response->getStatusCode(),
            'duration_ms' => round((microtime(true) - $start) * 1000, 2),
            'user_id' => $request->user()?->id,
            'ip' => $request->ip(),
        ]);

        // Send the id back so a client can quote it when reporting a bug.
        $response->headers->set('X-Request-Id', $requestId);

        return $response;
    }
}
