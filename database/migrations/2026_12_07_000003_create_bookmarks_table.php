<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pivot table for the "bookmarks" feature (behind the FEATURE_BOOKMARKS flag):
 * one row = one user saved one movie.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookmarks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('movie_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'movie_id']); // a movie can be bookmarked only once per user
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookmarks');
    }
};
