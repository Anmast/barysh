<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NewsSubmission extends Model
{
    protected $fillable = [
        'user_id', 'category_id', 'title', 'body',
        'cover_image', 'source_url',
        'status', 'reject_reason',
        'published_post_id', 'reviewed_by', 'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function publishedPost(): BelongsTo
    {
        return $this->belongsTo(Post::class, 'published_post_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending')->orderBy('created_at');
    }
}
