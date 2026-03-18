<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use App\Traits\HasComments;

class Post extends Model
{
    use HasComments;
    protected $fillable = [
        'user_id', 'category_id', 'title', 'slug',
        'excerpt', 'body', 'cover_image',
        'seo_title', 'seo_description', 'seo_keywords', 'og_image', 'canonical_url',
        'is_featured', 'status', 'published_at'
        
    ];

    protected $casts = [
        'is_featured'  => 'boolean',
        'published_at' => 'datetime',
    ];

    public function author(): BelongsTo   { return $this->belongsTo(User::class, 'user_id'); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                     ->where('published_at', '<=', now())
                     ->orderByDesc('published_at');
    }

    public function scopeFeatured($query)
    {
        return $query->published()->where('is_featured', true);
    }

    public function getExcerptAttribute($value): string
    {
        return $value ?: Str::limit(strip_tags($this->body), 160);
    }

    public function incrementViews(): void
    {
        $this->increment('views');
    }
}
