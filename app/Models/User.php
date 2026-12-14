<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

/**
 * @property int $id
 * @property string|null $name
 * @property string $email
 */
class User extends Authenticatable
{
    use HasApiTokens; // adds createToken(), tokens(), currentAccessToken()
    use HasFactory;

    protected $fillable = ['name', 'email', 'password'];

    /** Never send the password hash in a JSON response. */
    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed', // the password is hashed automatically when it is set
        ];
    }

    /**
     * Movies saved by the user (feature flag "bookmarks").
     *
     * @return BelongsToMany<Movie, $this>
     */
    public function bookmarks(): BelongsToMany
    {
        return $this->belongsToMany(Movie::class, 'bookmarks')->withTimestamps();
    }
}
