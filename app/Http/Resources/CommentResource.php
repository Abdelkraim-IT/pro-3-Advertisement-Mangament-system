<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
           return [
        'id'         => $this->id,
        'uuid'       => $this->uuid,
        'comment'    => $this->comment,
        'user'       => new UserResource($this->user),
        'replies'    => CommentResource::collection($this->whenLoaded('replies')),
        'created_at' => $this->created_at,
    ];
    }
}
