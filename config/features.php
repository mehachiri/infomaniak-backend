<?php

/*
|--------------------------------------------------------------------------
| Feature flags
|--------------------------------------------------------------------------
|
| Turn features on/off from the .env file, without touching the code.
| A disabled feature answers 404, as if it did not exist.
|
*/

return [

    // Users can save movies in a personal list: /api/bookmarks
    'bookmarks' => (bool) env('FEATURE_BOOKMARKS', false),

];
