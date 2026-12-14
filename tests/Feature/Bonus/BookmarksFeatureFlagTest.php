<?php

namespace Tests\Feature\Bonus;

use App\Models\Movie;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('bonus')]
#[Group('feature-flag')]
class BookmarksFeatureFlagTest extends TestCase
{
    use RefreshDatabase;

    public function test_bookmark_routes_return_404_when_the_flag_is_off()
    {
        config(['features.bookmarks' => false]);
        Sanctum::actingAs(User::factory()->create());
        $movie = Movie::factory()->create();

        $this->getJson('/api/bookmarks')->assertNotFound();
        $this->postJson("/api/movies/{$movie->id}/bookmark")->assertNotFound();
        $this->deleteJson("/api/movies/{$movie->id}/bookmark")->assertNotFound();
    }

    public function test_the_rest_of_the_api_still_works_when_the_flag_is_off()
    {
        config(['features.bookmarks' => false]);

        $this->getJson('/api/movies')->assertOk();
    }

    public function test_a_user_can_bookmark_and_unbookmark_a_movie_when_the_flag_is_on()
    {
        config(['features.bookmarks' => true]);
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        $movie = Movie::factory()->create();

        $this->postJson("/api/movies/{$movie->id}/bookmark")->assertNoContent();
        $this->postJson("/api/movies/{$movie->id}/bookmark")->assertNoContent(); // idempotent
        $this->assertDatabaseCount('bookmarks', 1);

        $this->getJson('/api/bookmarks')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $movie->id);

        $this->deleteJson("/api/movies/{$movie->id}/bookmark")->assertNoContent();
        $this->assertDatabaseCount('bookmarks', 0);
    }

    public function test_bookmarks_require_authentication_when_the_flag_is_on()
    {
        config(['features.bookmarks' => true]);

        $this->getJson('/api/bookmarks')->assertUnauthorized();
    }
}
