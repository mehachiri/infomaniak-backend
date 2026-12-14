<?php

namespace App\Models;

use App\Observers\MovieObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $title
 * @property int $year
 * @property string|null $poster
 */
#[ObservedBy(MovieObserver::class)]
class Movie extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'year', 'poster'];

    protected function casts(): array
    {
        return [
            'year' => 'integer', // always an int in the JSON, even if the request sent "2021" as text
        ];
    }

    /**
     * Get the reviews for the movie.
     *
     * @return HasMany<Review, $this>
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
