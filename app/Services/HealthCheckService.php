<?php

namespace App\Services;

use Closure;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Str;
use Throwable;

/**
 * Checks that every service the application depends on is really reachable.
 */
class HealthCheckService
{
    public const UP = 'up';
    public const DOWN = 'down';
    public const SKIPPED = 'skipped';

    /**
     * @return array<string, array{status: string, latency_ms?: float, error?: string}>
     */
    public function run(): array
    {
        return [
            'database' => $this->check(fn () => DB::select('select 1')),
            'cache' => $this->check(function () {
                // Write then read a random value: proves the cache store really works.
                $key = 'health:'.Str::random(8);
                Cache::put($key, 'ok', 10);
                $ok = Cache::pull($key) === 'ok';

                if (! $ok) {
                    throw new \RuntimeException('Cache read/write mismatch.');
                }
            }),
            'queue' => $this->checkQueue(),
            'external_api' => $this->check(function () {
                Http::timeout(3)
                    ->get(rtrim(config('services.movies_api.url'), '/').'/api/movies', ['_limit' => 1])
                    ->throw();
            }),
        ];
    }

    /**
     * @param  array<string, array{status: string}>  $results
     */
    public function isHealthy(array $results): bool
    {
        return collect($results)->every(fn (array $check) => $check['status'] !== self::DOWN);
    }

    /**
     * The queue broker is only checked when the queue really uses Redis
     * (in tests the "sync" driver is used: nothing to check).
     */
    private function checkQueue(): array
    {
        if (config('queue.default') !== 'redis') {
            return ['status' => self::SKIPPED];
        }

        return $this->check(function () {
            Redis::connection(config('queue.connections.redis.connection', 'default'))->ping();
        });
    }

    /**
     * Run one check, measure how long it took, and catch any failure.
     */
    private function check(Closure $probe): array
    {
        $start = microtime(true);

        try {
            $probe();

            return ['status' => self::UP, 'latency_ms' => $this->elapsed($start)];
        } catch (Throwable $e) {
            report($e); // still visible in the logs

            return [
                'status' => self::DOWN,
                'latency_ms' => $this->elapsed($start),
                // Error details only in debug mode: never leak internals in production.
                'error' => config('app.debug') ? $e->getMessage() : 'unavailable',
            ];
        }
    }

    private function elapsed(float $start): float
    {
        return round((microtime(true) - $start) * 1000, 2);
    }
}
