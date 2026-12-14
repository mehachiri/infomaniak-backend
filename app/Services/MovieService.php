<?php

namespace App\Services;

use App\Models\Movie;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Business logic for movies. The controller only deals with HTTP
 * (request in, response out) and delegates the real work here.
 */
class MovieService
{
    public function __construct(private readonly MovieCache $cache)
    {
    }

    /**
     * Search, sort and paginate movies. Results are cached.
     *
     * @param  array{search?: string|null, sort?: string|null, dir?: string|null, perPage?: int|string|null, page?: int|string|null}  $filters
     */
    public function paginate(array $filters): LengthAwarePaginator
    {
        $perPage = (int) ($filters['perPage'] ?? config('movies.per_page', 10));
        $page = (int) ($filters['page'] ?? 1);

        // One cache entry per combination of filters.
        $key = 'list:'.md5(json_encode([
            'search' => $filters['search'] ?? null,
            'sort' => $filters['sort'] ?? null,
            'dir' => $filters['dir'] ?? null,
            'perPage' => $perPage,
            'page' => $page,
        ]));

        return $this->cache->remember($key, function () use ($filters, $perPage, $page) {
            return Movie::query()
                ->when($filters['search'] ?? null, function ($query, string $search) {
                    $query->where('title', 'like', "%{$search}%");
                })
                ->when($filters['sort'] ?? null, function ($query, string $sort) use ($filters) {
                    $query->orderBy($sort, $filters['dir'] ?? 'asc');
                })
                ->orderBy('id') // stable order, also used when no sort is given
                ->paginate(perPage: $perPage, page: $page)
                ->withQueryString();
        });
    }

    /**
     * Find one movie by id (cached). Throws a 404 if it does not exist.
     */
    public function find(int $id): Movie
    {
        return $this->cache->remember("show:{$id}", fn () => Movie::findOrFail($id));
    }

    /**
     * @param  array{title: string, year: int, poster?: string|null}  $data
     */
    public function create(array $data): Movie
    {
        return Movie::create($data);
    }

    /**
     * @param  array{title?: string, year?: int, poster?: string|null}  $data
     */
    public function update(Movie $movie, array $data): Movie
    {
        $movie->update($data);

        return $movie;
    }

    public function delete(Movie $movie): void
    {
        $movie->delete();
    }
}
