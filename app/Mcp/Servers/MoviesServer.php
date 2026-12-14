<?php

namespace App\Mcp\Servers;

use App\Mcp\Tools\CreateReviewTool;
use App\Mcp\Tools\GetMovieTool;
use App\Mcp\Tools\ListMoviesTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;

/**
 * MCP server: lets an AI assistant (Claude Desktop, Cursor...) use the movie
 * application through "tools" instead of raw HTTP calls.
 * Routes are declared in routes/ai.php.
 */
#[Name('Movies')]
#[Version('1.0.0')]
#[Instructions('Search and browse the movie catalogue, read the details of a movie, and write reviews. Use list-movies-tool to find a movie id before calling the other tools.')]
class MoviesServer extends Server
{
    protected array $tools = [
        ListMoviesTool::class,
        GetMovieTool::class,
        CreateReviewTool::class,
    ];
}
