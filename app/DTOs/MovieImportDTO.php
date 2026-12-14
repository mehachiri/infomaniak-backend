<?php

namespace App\DTOs;

/**
 * Data Transfer Object describing one movie coming from an external source.
 *
 * It is the "contract" between the code that fetches movies (the sources)
 * and the code that stores them (MovieImporter / ImportMovieJob).
 */
final readonly class MovieImportDTO
{
    public function __construct(
        public string $title,
        public int $year,
        public ?string $poster = null,
    ) {
    }

    /**
     * Build a DTO from a raw array, e.g. one item of a JSON API response.
     *
     * @param  array{title: string, year: int|string, poster?: string|null}  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            title: (string) $data['title'],
            year: (int) $data['year'],
            poster: $data['poster'] ?? null,
        );
    }

    /**
     * @return array{title: string, year: int, poster: string|null}
     */
    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'year' => $this->year,
            'poster' => $this->poster,
        ];
    }
}
