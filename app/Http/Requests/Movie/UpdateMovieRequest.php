<?php

namespace App\Http\Requests\Movie;

/**
 * Validates the body of PATCH /api/movies/{movie}.
 *
 * Same rules as the creation, but every field is optional ("sometimes"):
 * a PATCH only sends the fields that change.
 */
class UpdateMovieRequest extends StoreMovieRequest
{
    public function rules(): array
    {
        return array_map(
            fn (array $rules) => ['sometimes', ...$rules],
            parent::rules(),
        );
    }
}
