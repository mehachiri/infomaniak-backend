<?php

namespace App\Services;

use App\Models\Movie;
use App\Models\Review;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Business logic for reviews.
 */
class ReviewService
{
    public function paginateForMovie(Movie $movie, ?int $perPage = null): LengthAwarePaginator
    {
        return $movie->reviews()
            ->orderBy('id')
            ->paginate($perPage ?? config('reviews.per_page', 5))
            ->withQueryString();
    }

    /**
     * @param  array{author: string, body: string}  $data
     */
    public function create(Movie $movie, array $data): Review
    {
        // Creating through the relation fills "movie_id" automatically.
        return $movie->reviews()->create($data);
    }

    /**
     * @param  array{author?: string, body?: string}  $data
     */
    public function update(Review $review, array $data): Review
    {
        $review->update($data);

        return $review;
    }

    public function delete(Review $review): void
    {
        $review->delete();
    }
}
