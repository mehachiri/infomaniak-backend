<?php

namespace App\Mcp\Tools;

use App\Http\Requests\Review\StoreReviewRequest;
use App\Http\Resources\ReviewResource;
use App\Models\Movie;
use App\Services\ReviewService;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;

#[Description('Write a review for a movie.')]
class CreateReviewTool extends Tool
{
    public function handle(Request $request, ReviewService $reviews): Response
    {
        // Same rules as POST /api/movies/{movie}/reviews, plus the movie id.
        $validated = $request->validate([
            'movie_id' => ['required', 'integer', 'exists:movies,id'],
            ...(new StoreReviewRequest())->rules(),
        ]);

        $review = $reviews->create(
            Movie::findOrFail($validated['movie_id']),
            ['author' => $validated['author'], 'body' => $validated['body']],
        );

        return Response::json((new ReviewResource($review))->resolve());
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'movie_id' => $schema->integer()->min(1)->required()->description('The id of the reviewed movie.'),
            'author' => $schema->string()->max(255)->required()->description('Name of the author of the review.'),
            'body' => $schema->string()->required()->description('Text of the review.'),
        ];
    }
}
