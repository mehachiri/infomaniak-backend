<?php

namespace App\Http\Requests\Review;

/**
 * Validates the body of PATCH /api/reviews/{review}: same rules, every field optional.
 */
class UpdateReviewRequest extends StoreReviewRequest
{
    public function rules(): array
    {
        return array_map(
            fn (array $rules) => ['sometimes', ...$rules],
            parent::rules(),
        );
    }
}
