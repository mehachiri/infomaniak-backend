<?php

namespace App\Mcp\Tools;

use App\Http\Resources\MovieResource;
use App\Services\MovieService;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('Get all the details of one movie, including its number of reviews.')]
#[IsReadOnly]
class GetMovieTool extends Tool
{
    public function handle(Request $request, MovieService $movies): Response
    {
        $validated = $request->validate(['id' => ['required', 'integer', 'min:1']]);

        try {
            $movie = $movies->find($validated['id']);
        } catch (ModelNotFoundException) {
            return Response::error("No movie found with id {$validated['id']}.");
        }

        return Response::json([
            ...(new MovieResource($movie))->resolve(),
            'reviews_count' => $movie->reviews()->count(),
        ]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'id' => $schema->integer()->min(1)->required()->description('The id of the movie.'),
        ];
    }
}
