<?php

namespace Tests\Feature\Bonus;

use App\Mcp\Servers\MoviesServer;
use App\Mcp\Tools\CreateReviewTool;
use App\Mcp\Tools\GetMovieTool;
use App\Mcp\Tools\ListMoviesTool;
use App\Models\Movie;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('bonus')]
#[Group('mcp')]
class McpServerTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_movies()
    {
        Movie::factory()->create(['title' => 'Interstellar']);
        Movie::factory()->create(['title' => 'Inception']);

        MoviesServer::tool(ListMoviesTool::class, ['search' => 'Inter'])
            ->assertOk()
            ->assertSee('Interstellar')
            ->assertDontSee('Inception');
    }

    public function test_it_returns_the_details_of_a_movie()
    {
        $movie = Movie::factory()->create(['title' => 'Arrival']);
        $movie->reviews()->create(['author' => 'Bob', 'body' => 'Great']);

        MoviesServer::tool(GetMovieTool::class, ['id' => $movie->id])
            ->assertOk()
            ->assertSee(['Arrival', '"reviews_count":1']);
    }

    public function test_it_returns_an_error_for_an_unknown_movie()
    {
        MoviesServer::tool(GetMovieTool::class, ['id' => 999])
            ->assertHasErrors();
    }

    public function test_it_creates_a_review()
    {
        $movie = Movie::factory()->create();

        MoviesServer::tool(CreateReviewTool::class, [
            'movie_id' => $movie->id,
            'author' => 'An AI agent',
            'body' => 'A very nice movie.',
        ])->assertOk();

        $this->assertDatabaseHas('reviews', [
            'movie_id' => $movie->id,
            'author' => 'An AI agent',
        ]);
    }

    public function test_it_validates_the_review()
    {
        MoviesServer::tool(CreateReviewTool::class, ['movie_id' => 999, 'author' => '', 'body' => ''])
            ->assertHasErrors();

        $this->assertDatabaseCount('reviews', 0);
    }
}
