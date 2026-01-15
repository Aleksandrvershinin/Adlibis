<?php

namespace App\Http\Resources;


use Illuminate\Http\Resources\Json\ResourceCollection;

class CommentCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray($request)
    {
        return [
            'data' => CommentResource::collection($this->collection),
            'meta' => [
                'path'          => $this->resource->path(),
                'per_page'      => $this->resource->perPage(),
                'next_cursor'   => $this->resource->nextCursor()?->encode(),
                'prev_cursor'   => $this->resource->previousCursor()?->encode(),
                'next_page_url' => $this->resource->nextPageUrl(),
                'prev_page_url' => $this->resource->previousPageUrl(),
            ],
        ];
    }
}
