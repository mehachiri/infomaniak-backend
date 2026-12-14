<?php

namespace App\Http\Controllers;

use App\Http\Resources\MovieResource;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

/**
 * "Bookmarks" feature: each logged-in user keeps a personal list of movies.
 * Only reachable when FEATURE_BOOKMARKS=true (see routes/api.php).
 */
class BookmarkController extends Controller
{
    /** GET /api/bookmarks */
    public function index(Request $request): AnonymousResourceCollection
    {
        return MovieResource::collection(
            $request->user()->bookmarks()->orderByPivot('created_at', 'desc')->paginate(config('movies.per_page'))
        );
    }

    /** POST /api/movies/{movie}/bookmark */
    public function store(Request $request, Movie $movie): Response
    {
        // syncWithoutDetaching = "add if not already there": calling it twice is harmless.
        $request->user()->bookmarks()->syncWithoutDetaching([$movie->id]);

        return response()->noContent();
    }

    /** DELETE /api/movies/{movie}/bookmark */
    public function destroy(Request $request, Movie $movie): Response
    {
        $request->user()->bookmarks()->detach($movie->id);

        return response()->noContent();
    }
}
