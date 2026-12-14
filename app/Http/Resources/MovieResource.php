<?php

namespace App\Http\Resources;

use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Decides exactly which fields of a Movie are sent in the JSON responses.
 *
 * @mixin Movie
 */
class MovieResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'year' => $this->year,
            'poster' => $this->poster,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
