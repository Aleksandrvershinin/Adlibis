<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class News extends Model
{
    protected $fillable = ['title', 'description'];
    protected static function booted()
    {
        static::deleting(function ($news) {
            foreach ($news->comments as $comment) {
                $comment->delete();
            }
        });
    }
    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }
}
