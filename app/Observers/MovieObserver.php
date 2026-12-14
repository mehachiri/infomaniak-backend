<?php

namespace App\Observers;

use App\Models\Movie;
use App\Services\MovieCache;

/**
 * Listens to the Movie model's events to keep the cache in sync with the database.
 */
class MovieObserver
{
    public function __construct(private readonly MovieCache $cache)
    {
    }

    /** Called after a create OR an update. */
    public function saved(Movie $movie): void
    {
        $this->cache->flush();
    }

    public function deleted(Movie $movie): void
    {
        $this->cache->flush();
    }
}
