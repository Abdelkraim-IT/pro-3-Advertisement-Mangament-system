<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
         return [
            'uuid'=>$this->uuid,
            'name'=>$this->name,
            'title'=>$this->title,
            'price'=>$this->price,
            'rating'=>$this->rating,
            'image_url' => $this->images ? url($this->images) : null,
            'description'=>$this->description,
            'video_path'=>$this->video_path ? url($this->video_path) : null,
            'user_id'=>$this->user_id,
            'categories_id'=>$this->categories_id,
            'category_name'=> $this->category ? $this->category->name : null, 
            'created_at'  => $this->created_at,
            'user'        => new UserResource($this->whenLoaded('user')),

        // التعليقات
        'comments' => CommentResource::collection(
            $this->comments()->whereNull('parent_id')->with('replies.user')->get()
            ),

        // التفاعلات
        'reactions'   => $this->reactions->map(function ($reaction) {
            return [
                'type' => $reaction->type,
                'user' => new UserResource($reaction->user),
            ];
        }),
        
        'likes_count' => $this->reactions()->where('liked', true)->count(),
        'average_rating' => round($this->ratings()->avg('rating'), 1),

    ];


    }
}
