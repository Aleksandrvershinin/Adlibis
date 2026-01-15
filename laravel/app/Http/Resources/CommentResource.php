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
            'id' => $this->id,
            'body' => $this->body,

            'user_id' => $this->user_id,

            'commentable_id' => $this->commentable_id,
            'commentable_type' => class_basename($this->commentable_type),

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            'comments' => CommentResource::collection(
                $this->whenLoaded('comments')
            ),
        ];
    }
}
