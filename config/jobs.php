<?php

return [

    /*
    | Maximum number of attempts for a queued job before it is marked as failed.
    */
    'tries' => (int) env('JOBS_TRIES', 3),

    /*
    | Seconds to wait between attempts, as a comma separated list in the .env
    | file (e.g. JOBS_BACKOFF="10,30"). Turned into an array of integers here.
    */
    'backoff' => array_map('intval', explode(',', env('JOBS_BACKOFF', '10,30'))),

];
