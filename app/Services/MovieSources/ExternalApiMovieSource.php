<?php

namespace App\Services\MovieSources;

use App\Contracts\MovieSource;
use App\DTOs\MovieImportDTO;
use Illuminate\Support\Facades\Http;

/**
 * Strategy that reads movies from our own (fake) third-party API.
 */
class ExternalApiMovieSource implements MovieSource
{
    public function fetch(): array
    {
        $url = rtrim(config('services.movies_api.url'), '/').'/api/movies';

        // throw() turns 4xx/5xx responses into an exception instead of silently returning nothing.
        $movies = Http::acceptJson()->get($url)->throw()->json() ?? [];

        return collect($movies)
            ->filter(fn ($movie) => is_array($movie) && isset($movie['title'], $movie['year']))
            ->map(fn (array $movie) => MovieImportDTO::fromArray($movie))
            ->values()
            ->all();
    }
}
