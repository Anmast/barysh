<?php

namespace App\Traits;

use App\Models\Comment;

trait HasComments
{
    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function approvedComments()
    {
        return $this->morphMany(Comment::class, 'commentable')
                    ->where('status', 'approved')
                    ->whereNull('parent_id')
                    ->with(['user', 'reactions', 'replies.user', 'replies.reactions'])
                    ->orderBy('created_at');
    }

    public function commentsCount(): int
    {
        return $this->morphMany(Comment::class, 'commentable')
                    ->where('status', 'approved')
                    ->count();
    }
}
