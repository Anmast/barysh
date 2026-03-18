<?php 
// ============================================================
// app/Models/Place.php
// ============================================================

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\HasComments;

class Place extends Model
{
    use HasComments;
    protected $fillable = [
        'category_id', 'name', 'slug', 'description',
        'address', 'lat', 'lng',
        'phone', 'website', 'working_hours',
        'seo_title', 'seo_description', 'seo_keywords',
        'images', 'cover_image', 'is_active'
    ];

    protected $casts = [
        'working_hours' => 'array',
        'images'        => 'array',
        'is_active'     => 'boolean',
        'lat'           => 'float',
        'lng'           => 'float',
    ];

    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function events(): HasMany     { return $this->hasMany(Event::class); }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getTodayHoursAttribute(): ?string
    {
        if (!$this->working_hours) return null;
        $days = ['sun','mon','tue','wed','thu','fri','sat'];
        $today = $days[now()->dayOfWeek];
        return $this->working_hours[$today] ?? null;
    }
}
