<?php

namespace App\Console\Commands;

use App\Jobs\ImportMovieJob;
use App\Services\MovieSources\MovieSourceFactory;
use Illuminate\Console\Command;
use Throwable;

class FetchMoviesAsync extends Command
{
    protected $signature = 'movies:fetch:async
                            {source=api : Where to fetch the movies from (api, tmdb)}';

    protected $description = 'Fetches movies from an external API and dispatches one queued job per movie.';

    public function handle(MovieSourceFactory $sources): int
    {
        try {
            $movies = $sources->make($this->argument('source'))->fetch();
        } catch (Throwable $e) {
            $this->error('Could not fetch the movies: '.$e->getMessage());

            return self::FAILURE;
        }

        foreach ($movies as $movie) {
            ImportMovieJob::dispatch($movie);
        }

        $this->info(sprintf('%d job(s) dispatched.', count($movies)));

        return self::SUCCESS;
    }
}
