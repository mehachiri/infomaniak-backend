<?php

use App\Mcp\Servers\MoviesServer;
use Laravel\Mcp\Facades\Mcp;

/*
|--------------------------------------------------------------------------
| MCP servers (loaded automatically by the laravel/mcp package)
|--------------------------------------------------------------------------
*/

// HTTP transport: http://localhost/mcp/movies (rate-limited like the REST API).
Mcp::web('/mcp/movies', MoviesServer::class)->middleware('throttle:movies');

// stdio transport: php artisan mcp:start movies
Mcp::local('movies', MoviesServer::class);
