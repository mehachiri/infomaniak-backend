<?php

namespace App\Services\MovieSources;

use App\Contracts\MovieSource;
use App\DTOs\MovieImportDTO;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Strategy that reads the popular movies from TMDB (https://www.themoviedb.org).
 *
 * TMDB returns 20 movies per page, so we read pages until we reach the
 * configured limit (100 by default).
 */
class TmdbMovieSource implements MovieSource
{
    public function fetch(): array
    {
        $token = config('services.tmdb.token');

        if (empty($token)) {
            throw new RuntimeException('TMDB_TOKEN is not set in your .env file.');
        }

        $limit = (int) config('services.tmdb.limit', 100);
        $movies = [];
        $page = 1;

        while (count($movies) < $limit) {
            $response = Http::withToken($token)
                ->acceptJson()
                ->get(config('services.tmdb.url').'/movie/popular', ['page' => $page])
                ->throw()
                ->json();

            foreach ($response['results'] ?? [] as $result) {
                // A movie without a release date has no year: we can't store it.
                if (empty($result['title']) || empty($result['release_date'])) {
                    continue;
                }

                $movies[] = new MovieImportDTO(
                    title: $result['title'],
                    year: (int) substr($result['release_date'], 0, 4),
                    poster: $result['poster_path']
                        ? config('services.tmdb.image_url').$result['poster_path']
                        : null,
                );
            }

            // Stop when TMDB has no more pages.
            if ($page >= ($response['total_pages'] ?? 0)) {
                break;
            }

            $page++;
        }

        return array_slice($movies, 0, $limit);
    }
}
