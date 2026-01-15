<?php

namespace App\Services;

use App\Models\Comment;
use App\Models\News;
use App\Models\VideoPost;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class CommentService
{
    public function create(array $data): Comment
    {
        $modelClass = match ($data['commentable_type']) {
            'news' => News::class,
            'video_post' => VideoPost::class,
            'comment' => Comment::class,
            default => throw new BadRequestHttpException("Unknown commentable type"),
        };

        $commentable = $modelClass::findOrFail($data['commentable_id']);

        return $commentable->comments()->create([
            'user_id' => $data['user_id'],
            'body' => $data['body'],
        ]);
    }
}
