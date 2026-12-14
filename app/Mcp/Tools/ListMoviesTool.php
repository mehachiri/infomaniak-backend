<?php

namespace App\Mcp\Tools;

use App\Http\Requests\Movie\IndexMovieRequest;
use App\Http\Resources\MovieResource;
use App\Services\MovieService;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Tool;
use Laravel\Mcp\Server\Tools\Annotations\IsReadOnly;

#[Description('List the movies, paginated. Can filter by title and sort by a column.')]
#[IsReadOnly]
class ListMoviesTool extends Tool
{
    public function handle(Request $request, MovieService $movies): Response
    {
        // Same validation rules as the REST endpoint GET /api/movies.
        $filters = $request->validate((new IndexMovieRequest())->rules());

        $paginator = $movies->paginate($filters);

        return Response::json([
            'data' => MovieResource::collection($paginator->items())->resolve(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'search' => $schema->string()->description('Only return movies whose title contains this text.'),
            'sort' => $schema->string()->enum(IndexMovieRequest::SORTABLE_COLUMNS)->description('Column to sort on.'),
            'dir' => $schema->string()->enum(['asc', 'desc'])->description('Sort direction.'),
            'perPage' => $schema->integer()->min(1)->max(100)->description('Movies per page (default 10).'),
            'page' => $schema->integer()->min(1)->description('Page number (default 1).'),
        ];
    }
}
