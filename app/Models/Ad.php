<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ad extends Model
{
    protected $fillable = [
        'user_id', 'category_id', 'title', 'slug', 'description',
        'price', 'price_label', 'ad_type',
        'contact_name', 'contact_phone', 'contact_email',
        'images', 'status', 'reject_reason', 'archived_at',
        'moderated_by', 'moderated_at', 'expires_at'
    ];

    protected $casts = [
        'images'       => 'array',
        'moderated_at' => 'datetime',
        'expires_at'   => 'datetime',
        'price'        => 'decimal:2',
        'archived_at' => 'datetime',
    ];

    public function category(): BelongsTo  { return $this->belongsTo(Category::class); }
    public function moderator(): BelongsTo { return $this->belongsTo(User::class, 'moderated_by'); }
    public function user(): BelongsTo      { return $this->belongsTo(User::class); }

    public function isOwnedBy(User $user): bool
    {
        return $this->user_id === $user->id;
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved')
                     ->whereNull('archived_at')
                     ->where(fn($q) => $q->whereNull('expires_at')
                                         ->orWhere('expires_at', '>', now()))
                     ->orderByDesc('created_at');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending')->orderBy('created_at');
    }
    public function scopeArchived($query)
    {
        return $query->whereNotNull('archived_at')->orderByDesc('archived_at');
    }
    
    public function scopeExpired($query)
    {
        return $query->where('status', 'approved')
                     ->whereNotNull('expires_at')
                     ->where('expires_at', '<', now())
                     ->whereNull('archived_at');
    }
    public function archive(): void
    {
        $this->update(['archived_at' => now()]);
    }

    public function getDisplayPriceAttribute(): string
    {
        if ($this->price_label) return $this->price_label;
        if ($this->price)       return number_format($this->price, 0, '.', ' ') . ' ₽';
        return 'Цена не указана';
    }

    public function approve(User $moderator): void
    {
        $this->update([
            'status'       => 'approved',
            'moderated_by' => $moderator->id,
            'moderated_at' => now(),
            'expires_at'   => now()->addDays(30),
            'archived_at'  => null,
        ]);
    }

    public function reject(User $moderator, string $reason): void
    {
        $this->update([
            'status'        => 'rejected',
            'reject_reason' => $reason,
            'moderated_by'  => $moderator->id,
            'moderated_at'  => now(),
        ]);
    }
}
