<?php

namespace Tests\Feature;

use App\DTOs\MovieImportDTO;
use App\Jobs\ImportMovieJob;
use App\Models\Movie;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

class QueueTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    #[Group('queue')]
    public function test_the_async_command_exists()
    {
        $this->assertFileExists(app_path('Console/Commands/FetchMoviesAsync.php'));
    }

    #[Group('queue')]
    public function test_the_async_command_dispatches_a_job_per_movie()
    {
        Bus::fake();

        $movies = Movie::factory(3)->make();

        Http::fake([
            env('EXTERNAL_MOVIES_API', 'http://localhost:3000') . '/api/movies' => Http::response($movies->toArray())
        ]);

        $this->artisan('movies:fetch:async');

        Bus::assertDispatched(ImportMovieJob::class, 3);
    }

    #[Group('queue')]
    public function test_the_job_implements_should_queue()
    {
        $dto = new MovieImportDTO(
            title: $this->faker->sentence,
            year: (int) $this->faker->year,
            poster: $this->faker->imageUrl,
        );

        $job = new ImportMovieJob($dto);

        $this->assertInstanceOf(ShouldQueue::class, $job);
    }

    #[Group('queue')]
    public function test_the_job_inserts_a_movie()
    {
        $dto = new MovieImportDTO(
            title: $this->faker->sentence,
            year: (int) $this->faker->year,
            poster: $this->faker->imageUrl,
        );

        (new ImportMovieJob($dto))->handle();

        $this->assertDatabaseCount('movies', 1);
        $this->assertDatabaseHas('movies', [
            'title' => $dto->title,
            'year' => $dto->year,
            'poster' => $dto->poster,
        ]);
    }

    #[Group('queue')]
    public function test_the_job_uses_configuration_for_retries()
    {
        $dto = new MovieImportDTO(
            title: $this->faker->sentence,
            year: (int) $this->faker->year,
            poster: $this->faker->imageUrl,
        );

        $job = new ImportMovieJob($dto);

        $this->assertSame(3, $job->tries);
        $this->assertSame([10, 30], $job->backoff);
    }
}
