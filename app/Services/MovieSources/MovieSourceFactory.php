<?php

namespace App\Services\MovieSources;

use App\Contracts\MovieSource;
use InvalidArgumentException;

/**
 * Picks the right strategy from the name given on the command line.
 */
class MovieSourceFactory
{
    /** Map "name typed by the user" => strategy class. */
    public const SOURCES = [
        'api' => ExternalApiMovieSource::class,
        'tmdb' => TmdbMovieSource::class,
    ];

    public function make(string $source): MovieSource
    {
        if (! array_key_exists($source, self::SOURCES)) {
            throw new InvalidArgumentException(sprintf(
                'Unknown source [%s]. Available sources: %s.',
                $source,
                implode(', ', array_keys(self::SOURCES)),
            ));
        }

        // app() builds the object through Laravel's container.
        return app(self::SOURCES[$source]);
    }
}
