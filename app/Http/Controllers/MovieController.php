<?php

namespace App\Http\Controllers;

use App\Http\Requests\Movie\IndexMovieRequest;
use App\Http\Requests\Movie\StoreMovieRequest;
use App\Http\Requests\Movie\UpdateMovieRequest;
use App\Http\Resources\MovieResource;
use App\Models\Movie;
use App\Services\MovieService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

/**
 * REST API for movies. Validation lives in the FormRequests,
 * business logic in MovieService, JSON formatting in MovieResource.
 */
class MovieController extends Controller
{
    public function __construct(private readonly MovieService $movies)
    {
    }

    /** GET /api/movies?search=&sort=&dir=&perPage= */
    public function index(IndexMovieRequest $request): AnonymousResourceCollection
    {
        return MovieResource::collection($this->movies->paginate($request->validated()));
    }

    /** GET /api/movies/{movie} */
    public function show(int $movie): MovieResource
    {
        return new MovieResource($this->movies->find($movie));
    }

    /** POST /api/movies */
    public function store(StoreMovieRequest $request): JsonResponse
    {
        $movie = $this->movies->create($request->validated());

        return (new MovieResource($movie))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /** PATCH /api/movies/{movie} */
    public function update(UpdateMovieRequest $request, Movie $movie): MovieResource
    {
        return new MovieResource($this->movies->update($movie, $request->validated()));
    }

    /** DELETE /api/movies/{movie} */
    public function destroy(Movie $movie): Response
    {
        $this->movies->delete($movie);

        return response()->noContent();
    }
}
