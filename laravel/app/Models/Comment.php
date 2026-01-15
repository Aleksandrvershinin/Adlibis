<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    protected $fillable = ['user_id', 'body'];

    protected static function booted()
    {
        static::deleting(function ($comment) {
            foreach ($comment->comments as $child) {
                $child->delete();
            }
        });
    }

    public function commentable(): MorphTo
    {
        return $this->morphTo();
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable')->with('comments');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
