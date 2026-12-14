<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    // Our fake third-party movies API (see docker-compose.yml, service "movies-api").
    'movies_api' => [
        'url' => env('EXTERNAL_MOVIES_API', 'http://localhost:3000'),
    ],

    // The Movie Database: https://developer.themoviedb.org
    'tmdb' => [
        'token' => env('TMDB_TOKEN'), // "API Read Access Token" from your TMDB account settings
        'url' => env('TMDB_URL', 'https://api.themoviedb.org/3'),
        'image_url' => env('TMDB_IMAGE_URL', 'https://image.tmdb.org/t/p/w500'),
        'limit' => (int) env('TMDB_LIMIT', 100),
    ],

];
