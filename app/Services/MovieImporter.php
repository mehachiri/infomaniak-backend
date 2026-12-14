<?php

namespace App\Services;

use App\DTOs\MovieImportDTO;
use App\Models\Movie;

/**
 * Stores one imported movie in the database.
 *
 * Shared by the synchronous command (movies:fetch) and the queued job
 * (ImportMovieJob) so the insertion logic lives in a single place.
 */
class MovieImporter
{
    public function import(MovieImportDTO $movie): Movie
    {
        // firstOrCreate makes the import idempotent: running the command twice
        // does not create the same movie twice.
        return Movie::firstOrCreate(
            ['title' => $movie->title, 'year' => $movie->year],
            ['poster' => $movie->poster],
        );
    }
}
