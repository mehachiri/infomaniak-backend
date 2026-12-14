<?php

namespace App\Contracts;

use App\DTOs\MovieImportDTO;

/**
 * Strategy interface: every place we can import movies from implements it.
 *
 * The rest of the application only knows this interface, so adding a new
 * source (IMDb, a CSV file...) never requires touching the commands.
 */
interface MovieSource
{
    /**
     * Fetch the movies from the source.
     *
     * @return list<MovieImportDTO>
     */
    public function fetch(): array;
}
