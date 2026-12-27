<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'title'          => $this->title,
            'type'           => $this->type,
            'genre'          => $this->genre,
            'total_episodes' => $this->total_episodes,
            'rating'         => $this->rating,
            'poster_url'     => $this->poster_url,
            'synopsis'       => $this->synopsis,
            'thumbnail_url' => $this->thumbnail_path ? url('storage/' . $this->thumbnail_path) : null,
            'collected_by'   => UserResource::collection($this->whenLoaded('users')),
            'created_at'     => $this->created_at?->toDateTimeString(),
        ];
    }
}
