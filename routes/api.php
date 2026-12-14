<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Every route of this file is automatically prefixed with "/api".
| "throttle:movies" applies the rate limiter defined in AppServiceProvider.
| "auth:sanctum" requires a valid "Authorization: Bearer <token>" header.
|
*/

// Accounts
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1'); // slows down password guessing
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::middleware('throttle:movies')->group(function () {
    // Public (guests allowed)
    Route::get('/movies', [MovieController::class, 'index']);
    Route::get('/movies/{movie}', [MovieController::class, 'show'])->whereNumber('movie');

    Route::get('/movies/{movie}/reviews', [ReviewController::class, 'index']);
    Route::post('/movies/{movie}/reviews', [ReviewController::class, 'store']);
    Route::get('/reviews/{review}', [ReviewController::class, 'show']);
    Route::patch('/reviews/{review}', [ReviewController::class, 'update']);
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy']);

    // Protected (logged-in users only)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/movies', [MovieController::class, 'store']);
        Route::patch('/movies/{movie}', [MovieController::class, 'update']);
        Route::delete('/movies/{movie}', [MovieController::class, 'destroy']);
    });

    // Feature flag FEATURE_BOOKMARKS: 404 when disabled (checked BEFORE authentication).
    Route::middleware(['feature:bookmarks', 'auth:sanctum'])->group(function () {
        Route::get('/bookmarks', [BookmarkController::class, 'index']);
        Route::post('/movies/{movie}/bookmark', [BookmarkController::class, 'store']);
        Route::delete('/movies/{movie}/bookmark', [BookmarkController::class, 'destroy']);
    });
});
