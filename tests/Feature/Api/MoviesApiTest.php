<?php

namespace Tests\Feature\Api;

use App\Models\Movie;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

class MoviesApiTest extends TestCase
{
    use WithFaker;
    use RefreshDatabase;

        #[Group('api')]
    #[Group('api:list')]
    public function test_it_returns_the_list_of_movies()
    {
        $movies = Movie::factory(5)->create();

        $response = $this->getJson("/api/movies");

        $response->assertJsonFragment(['data' => $movies->toArray()]);
    }

        #[Group('api')]
    #[Group('api:filter')]
    public function test_it_filters_the_list_of_movies_by_name()
    {
        // Create 5 movies that we should never find
        Movie::factory(5)->create([
            'title' => 'movie' . $this->faker->numerify('##')
        ]);

        // Create two movies that we should always find
        $toFind = Movie::factory(2)->create([
            'title' => 'find_me' . $this->faker->numerify('##')
        ]);

        $response = $this->getJson('/api/movies?search=find_me');

        $response->assertJsonCount(2, 'data');
        $response->assertJsonFragment(['data' => $toFind->toArray()]);
    }

        #[Group('api')]
    #[Group('api:pagination')]
    public function test_it_returns_a_paginated_response_of_movies_with_a_default_per_page_number()
    {
        Movie::factory(20)->create();

        $response = $this->getJson('/api/movies');

        $response->assertJsonFragment(['total' => 20]);

        $response->assertJsonCount(10, 'data');
    }

        #[Group('config')]
    public function test_it_returns_a_paginated_response_of_movies_with_a_default_per_page_number_retrieved_from_config()
    {
        Movie::factory(20)->create();

        config(['movies.per_page' => 7]);

        $response = $this->getJson('/api/movies');

        $response->assertJsonFragment(['total' => 20]);

        $response->assertJsonCount(7, 'data');
    }

        #[Group('api')]
    #[Group('api:pagination')]
    public function test_it_returns_a_paginated_response_of_movies_with_a_custom_per_page_number()
    {
        Movie::factory(20)->create();

        $response = $this->getJson('/api/movies?perPage=5');

        $response->assertJsonFragment(['total' => 20]);
        $response->assertJsonCount(5, 'data');
    }

        #[Group('api')]
    #[Group('api:show')]
    public function test_it_returns_the_details_of_a_movie()
    {
        $movie = Movie::factory()->create();

        $response = $this->getJson("/api/movies/{$movie->id}");

        $response->assertExactJson(['data' => $movie->toArray()]);
    }

        #[Group('api')]
    #[Group('api:create')]
    public function test_it_inserts_a_movie_in_the_database()
    {
        // Bonus "Account Management": writing movies requires an authenticated user.
        Sanctum::actingAs(User::factory()->create());

        $movie = Movie::factory()->make()
            ->only(['title', 'year', 'poster']);

        $this->postJson('/api/movies', $movie);

        $this->assertDatabaseCount('movies', 1);
        $this->assertDatabaseHas('movies', $movie);
    }

        #[Group('api')]
    #[Group('api:update')]
    public function test_it_updates_a_movie_in_the_database()
    {
        // Bonus "Account Management": writing movies requires an authenticated user.
        Sanctum::actingAs(User::factory()->create());

        $originalMovie = Movie::factory()->create();
        $this->assertDatabaseHas('movies', ['title' => $originalMovie->title]);

        $this->patchJson("/api/movies/{$originalMovie->id}", [
            'title' => $newTitle = $originalMovie->title . ' updated'
        ]);

        $this->assertDatabaseCount('movies', 1);
        $this->assertDatabaseHas('movies', ['title' => $newTitle]);
    }

        #[Group('api')]
    #[Group('api:update')]
    public function test_it_removes_the_poster_if_null_is_given()
    {
        // Bonus "Account Management": writing movies requires an authenticated user.
        Sanctum::actingAs(User::factory()->create());

        $movie = Movie::factory()->create();

        $this->patchJson("/api/movies/{$movie->id}", [
            'poster' => null,
        ]);

        $this->assertDatabaseHas('movies', [
            'title' => $movie->title,
            'year' => $movie->year,
            'poster' => null,
        ]);
    }

        #[Group('api')]
    #[Group('api:validate')]
    public function test_it_doesnt_add_a_movie_if_wrong_parameter()
    {
        // Bonus "Account Management": writing movies requires an authenticated user.
        Sanctum::actingAs(User::factory()->create());

        $response = $this->postJson('/api/movies', [
            'title' => 123456,
            'year' => 'year',
            'poster' => 987654
        ]);

        $response->assertJsonValidationErrors(['title', 'year', 'poster']);
        $response->assertStatus(422);
        $this->assertDatabaseCount('movies', 0);
    }

        #[Group('api')]
    #[Group('api:validate')]
    public function test_it_doesnt_update_a_movie_if_wrong_parameter()
    {
        // Bonus "Account Management": writing movies requires an authenticated user.
        Sanctum::actingAs(User::factory()->create());

        $movie = Movie::factory()->create();
        $this->assertDatabaseHas('movies', [
            'title'  => $movie->title,
            'year'   => $movie->year,
            'poster' => $movie->poster
        ]);

        $response = $this->patchJson("/api/movies/{$movie->id}", [
            'title' => 123456,
            'year' => 'year',
            'poster' => 987654
        ]);

        $response->assertJsonValidationErrors(['title', 'year', 'poster']);
        $response->assertStatus(422);
        $this->assertDatabaseCount('movies', 1);
        $this->assertDatabaseHas('movies', [
            'title'  => $movie->title,
            'year'   => $movie->year,
            'poster' => $movie->poster
        ]);
    }

        #[Group('api')]
    #[Group('api:delete')]
    public function test_it_deletes_a_movie_from_the_database()
    {
        // Bonus "Account Management": writing movies requires an authenticated user.
        Sanctum::actingAs(User::factory()->create());

        $movie = Movie::factory()->create();
        $this->assertDatabaseCount('movies', 1);

        $this->deleteJson("/api/movies/{$movie->id}")
            ->assertSuccessful();

        $this->assertDatabaseCount('movies', 0);
    }
}
