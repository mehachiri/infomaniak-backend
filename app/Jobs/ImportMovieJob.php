<?php

namespace App\Jobs;

use App\DTOs\MovieImportDTO;
use App\Services\MovieImporter;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Inserts ONE movie in the database. Runs in the background (queue worker).
 */
class ImportMovieJob implements ShouldQueue
{
    use Queueable;

    /** How many times the job may be attempted before being marked as failed. */
    public int $tries;

    /** Seconds to wait before each retry: [before 2nd attempt, before 3rd attempt]. */
    public array $backoff;

    public function __construct(public readonly MovieImportDTO $movie)
    {
        $this->tries = (int) config('jobs.tries', 3);
        $this->backoff = config('jobs.backoff', [10, 30]);
    }

    public function handle(?MovieImporter $importer = null): void
    {
        // When the worker runs the job, Laravel injects the importer.
        // When the job is called by hand (e.g. in a test), we resolve it ourselves.
        ($importer ?? app(MovieImporter::class))->import($this->movie);
    }
}
