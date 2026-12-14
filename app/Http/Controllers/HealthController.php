<?php

namespace App\Http\Controllers;

use App\Services\HealthCheckService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

/**
 * GET /health : 200 when every dependency is up, 503 when at least one is down.
 */
class HealthController extends Controller
{
    public function __invoke(HealthCheckService $health): JsonResponse
    {
        $checks = $health->run();
        $healthy = $health->isHealthy($checks);

        return response()->json(
            [
                'status' => $healthy ? 'ok' : 'fail',
                'checks' => $checks,
            ],
            $healthy ? Response::HTTP_OK : Response::HTTP_SERVICE_UNAVAILABLE,
        );
    }
}
