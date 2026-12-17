<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'title'             => $this->title,
            'slug'              => $this->slug,
            'description'       => $this->description,
            'price'             => (float) $this->price,
            'formatted_price'   => $this->formatted_price,
            'cover_url'         => $this->cover_url,
            'is_featured'       => $this->is_featured,
            'author'            => $this->whenLoaded('author', fn () => [
                                    'id' => $this->author->id,
                                    'name' => $this->author->name,
            ]),
            'created_at'        => $this->created_at?->toDateString(),
        ];
    }
}
