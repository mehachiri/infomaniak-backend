<?php

namespace App\Services;

use Closure;
use Illuminate\Support\Facades\Cache;

/**
 * Small wrapper around Laravel's cache for everything related to movies.
 *
 * Invalidation trick: every key contains a "version" number. When a movie is
 * created, updated or deleted we increase the version, so all the old keys are
 * simply never read again (Redis deletes them after their TTL). This works with
 * every cache driver, unlike cache tags.
 */
class MovieCache
{
    private const VERSION_KEY = 'movies:version';

    /**
     * Return the cached value for $key, or run $callback and cache its result.
     */
    public function remember(string $key, Closure $callback): mixed
    {
        return Cache::remember(
            sprintf('movies:v%d:%s', $this->version(), $key),
            config('movies.cache_ttl', 60),
            $callback,
        );
    }

    /**
     * Invalidate every cached movie entry.
     */
    public function flush(): void
    {
        Cache::add(self::VERSION_KEY, 1); // make sure the key exists before incrementing it
        Cache::increment(self::VERSION_KEY);
    }

    private function version(): int
    {
        return (int) Cache::get(self::VERSION_KEY, 1);
    }
}
