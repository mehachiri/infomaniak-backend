<?php

namespace App\Http\Requests\Movie;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates the body of POST /api/movies.
 * If a rule fails, Laravel automatically answers 422 with the list of errors.
 */
class StoreMovieRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            // 1888 = oldest known film. A smallint column cannot hold more than 32767 anyway.
            'year' => ['required', 'integer', 'min:1888', 'max:'.(now()->year + 10)],
            'poster' => ['nullable', 'string', 'url', 'max:255'],
        ];
    }
}
