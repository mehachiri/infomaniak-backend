<?php

namespace Tests\Feature\Bonus;

use App\Models\Movie;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('bonus')]
#[Group('auth')]
class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_register_and_receives_a_token()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Meryem',
            'email' => 'meryem@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.user.email', 'meryem@example.com')
            ->assertJsonStructure(['data' => ['token', 'token_type']])
            ->assertJsonMissingPath('data.user.password');

        $this->assertDatabaseHas('users', ['email' => 'meryem@example.com']);
    }

    public function test_registration_is_validated()
    {
        $this->postJson('/api/register', ['email' => 'not-an-email', 'password' => 'short'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email', 'password']);
    }

    public function test_a_user_can_login_with_valid_credentials()
    {
        $user = User::factory()->create(['password' => 'secret-password']);

        $this->postJson('/api/login', ['email' => $user->email, 'password' => 'secret-password'])
            ->assertOk()
            ->assertJsonStructure(['data' => ['token']]);
    }

    public function test_login_fails_with_a_wrong_password()
    {
        $user = User::factory()->create(['password' => 'secret-password']);

        $this->postJson('/api/login', ['email' => $user->email, 'password' => 'wrong-password'])
            ->assertUnauthorized();
    }

    public function test_logout_revokes_the_token()
    {
        $user = User::factory()->create();
        $token = $user->createToken('api')->plainTextToken;

        $this->withToken($token)->postJson('/api/logout')->assertNoContent();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_guests_cannot_create_update_or_delete_movies()
    {
        $movie = Movie::factory()->create();

        $this->postJson('/api/movies', ['title' => 'A', 'year' => 2020])->assertUnauthorized();
        $this->patchJson("/api/movies/{$movie->id}", ['title' => 'B'])->assertUnauthorized();
        $this->deleteJson("/api/movies/{$movie->id}")->assertUnauthorized();

        $this->assertDatabaseHas('movies', ['id' => $movie->id, 'title' => $movie->title]);
    }

    public function test_guests_can_still_read_movies_and_reviews()
    {
        $movie = Movie::factory()->create();
        $review = $movie->reviews()->create(['author' => 'Bob', 'body' => 'Great']);

        $this->getJson('/api/movies')->assertOk();
        $this->getJson("/api/movies/{$movie->id}")->assertOk();
        $this->getJson("/api/movies/{$movie->id}/reviews")->assertOk();
        $this->getJson("/api/reviews/{$review->id}")->assertOk();
    }

    public function test_a_bearer_token_gives_access_to_protected_routes()
    {
        $token = User::factory()->create()->createToken('api')->plainTextToken;

        $this->withToken($token)
            ->postJson('/api/movies', ['title' => 'Dune', 'year' => 2021])
            ->assertCreated();

        $this->assertDatabaseHas('movies', ['title' => 'Dune']);
    }
}
