<?php

namespace App\Http\Controllers;

use App\Http\Requests\Review\IndexReviewRequest;
use App\Http\Requests\Review\StoreReviewRequest;
use App\Http\Requests\Review\UpdateReviewRequest;
use App\Http\Resources\ReviewResource;
use App\Models\Movie;
use App\Models\Review;
use App\Services\ReviewService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

/**
 * REST API for reviews.
 */
class ReviewController extends Controller
{
    public function __construct(private readonly ReviewService $reviews)
    {
    }

    /** GET /api/movies/{movie}/reviews?perPage= */
    public function index(IndexReviewRequest $request, Movie $movie): AnonymousResourceCollection
    {
        $perPage = $request->validated('perPage');

        return ReviewResource::collection(
            $this->reviews->paginateForMovie($movie, $perPage !== null ? (int) $perPage : null)
        );
    }

    /** POST /api/movies/{movie}/reviews */
    public function store(StoreReviewRequest $request, Movie $movie): JsonResponse
    {
        $review = $this->reviews->create($movie, $request->validated());

        return (new ReviewResource($review))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /** GET /api/reviews/{review} */
    public function show(Review $review): ReviewResource
    {
        return new ReviewResource($review);
    }

    /** PATCH /api/reviews/{review} */
    public function update(UpdateReviewRequest $request, Review $review): ReviewResource
    {
        return new ReviewResource($this->reviews->update($review, $request->validated()));
    }

    /** DELETE /api/reviews/{review} */
    public function destroy(Review $review): Response
    {
        $this->reviews->delete($review);

        return response()->noContent();
    }
}
