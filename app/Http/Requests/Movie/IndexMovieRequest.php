<?php

namespace App\Http\Requests\Movie;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates the query string of GET /api/movies.
 */
class IndexMovieRequest extends FormRequest
{
    /** Columns the client is allowed to sort on (whitelist, never trust user input in orderBy). */
    public const SORTABLE_COLUMNS = ['id', 'title', 'year', 'created_at', 'updated_at'];

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:255'],
            'perPage' => ['nullable', 'integer', 'min:1', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
            'sort' => ['nullable', 'string', 'in:'.implode(',', self::SORTABLE_COLUMNS)],
            'dir' => ['nullable', 'string', 'in:asc,desc'],
        ];
    }
}
