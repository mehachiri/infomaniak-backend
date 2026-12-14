<?php

return [

    /*
    | Number of movies per page when the "perPage" query parameter is missing.
    */
    'per_page' => (int) env('MOVIES_PER_PAGE', 10),

    /*
    | Maximum number of requests per minute on the movie/review API (per IP for guests).
    */
    'rate_limit' => (int) env('MOVIES_RATE_LIMIT', 30),

    /*
    | How long (in seconds) movies are kept in the cache.
    */
    'cache_ttl' => (int) env('MOVIES_CACHE_TTL', 60),

];
