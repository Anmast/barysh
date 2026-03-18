<?php 
// ============================================================
// app/Models/Event.php
// ============================================================

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\HasComments;

class Event extends Model
{
    use HasComments;
    protected $fillable = [
        'user_id', 'place_id', 'title', 'slug',
        'description', 'cover_image', 'price',
        'seo_title', 'seo_description',
        'starts_at', 'ends_at', 'location_text', 'status'
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at'   => 'datetime',
        'price'     => 'decimal:2',
    ];

    public function author(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
    public function place(): BelongsTo  { return $this->belongsTo(Place::class); }

    public function scopeUpcoming($query)
    {
        return $query->where('status', 'published')
                     ->where('starts_at', '<=', now())
                     ->where(function($q) {
                         $q->whereNull('ends_at')
                           ->orWhere('ends_at', '>=', now());
                     })
                     ->orderBy('starts_at');
    }

    public function getIsFreeAttribute(): bool
    {
        return is_null($this->price) || $this->price == 0;
    }

    public function getLocationAttribute(): string
    {
        return $this->place?->name ?? $this->location_text ?? 'Место уточняется';
    }
}
