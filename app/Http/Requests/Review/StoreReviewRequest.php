<?php

namespace App\Http\Requests\Review;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates the body of POST /api/movies/{movie}/reviews.
 */
class StoreReviewRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'author' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:10000'],
        ];
    }
}
