<?php

namespace App\Console\Commands;

use App\Services\MovieImporter;
use App\Services\MovieSources\MovieSourceFactory;
use Illuminate\Console\Command;
use Throwable;

class FetchMovies extends Command
{
    protected $signature = 'movies:fetch
                            {source=api : Where to fetch the movies from (api, tmdb)}';

    protected $description = 'Fetches movies from an external API and inserts them in the database.';

    public function handle(MovieSourceFactory $sources, MovieImporter $importer): int
    {
        try {
            $movies = $sources->make($this->argument('source'))->fetch();
        } catch (Throwable $e) {
            $this->error('Could not fetch the movies: '.$e->getMessage());

            return self::FAILURE;
        }

        foreach ($movies as $movie) {
            $importer->import($movie);
        }

        $this->info(sprintf('%d movie(s) imported.', count($movies)));

        return self::SUCCESS;
    }
}
