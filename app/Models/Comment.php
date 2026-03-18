<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Comment extends Model
{
    protected $fillable = [
        'user_id', 'guest_name',
        'commentable_type', 'commentable_id',
        'parent_id', 'body', 'status',
        'approved_at', 'moderated_by',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    // Связи
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function commentable(): MorphTo
    {
        return $this->morphTo();
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(Comment::class, 'parent_id')
                    ->where('status', 'approved')
                    ->with(['user', 'reactions'])
                    ->orderBy('created_at');
    }

    public function moderator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderated_by');
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(CommentReaction::class);
    }

    public function getLikesCountAttribute(): int
    {
        return $this->reactions->where('type', 'like')->count();
    }

    public function getDislikesCountAttribute(): int
    {
        return $this->reactions->where('type', 'dislike')->count();
    }

    public function getUserReactionAttribute(): ?string
    {
        if (!auth()->check()) return null;
        return $this->reactions->where('user_id', auth()->id())->first()?->type;
    }

    // Scopes
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRoots($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    // Helpers
    public function getAuthorNameAttribute(): string
    {
        return $this->user?->name ?? $this->guest_name ?? 'Аноним';
    }

    public function getAuthorAvatarAttribute(): ?string
    {
        return $this->user?->avatar;
    }

    public function approve(?User $moderator = null): void
    {
        $this->update([
            'status'       => 'approved',
            'approved_at'  => now(),
            'moderated_by' => $moderator?->id,
        ]);
    }

    public function reject(?User $moderator = null): void
    {
        $this->update([
            'status'       => 'rejected',
            'moderated_by' => $moderator?->id,
        ]);
    }
}
