<?php

namespace Tests\Feature;

use App\Models\Movie;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

class SortingTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    #[Group('sorting')]
    public function test_the_movies_are_sorted_according_to_the_query_parameters()
    {
        Movie::factory()->create(['title' => 'A']);
        Movie::factory()->create(['title' => 'B']);

        $this->getJson('/api/movies?sort=title&dir=desc')
            ->assertJsonPath('data.0.title', 'B')
            ->assertJsonPath('data.1.title', 'A');
    }

    #[Group('sorting')]
    public function test_it_filters_the_list_of_movies_by_name_and_sort_by_year()
    {
        // Create 5 movies that we should never find
        Movie::factory(5)->create([
            'title' => 'movie' . $this->faker->numerify('##'),
            'year' => 2021,
        ]);

        // Create two movies that we should always find
        Movie::factory(1)->create([
            'title' => 'find_me' . $this->faker->numerify('##'),
            'year' => 2024,
        ]);

        Movie::factory(1)->create([
            'title' => 'find_me' . $this->faker->numerify('##'),
            'year' => 2021,
        ]);

        $response = $this->getJson('/api/movies?search=find_me&sort=year&dir=desc');

        $response->assertJsonCount(2, 'data');
        $this->assertTrue($response->json('data')[0]['year'] >= $response->json('data')[1]['year']);
    }
}
