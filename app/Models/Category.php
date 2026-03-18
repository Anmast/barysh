<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['type', 'name', 'h1', 'slogan', 'slug', 'icon', 'image', 'sort_order', 'description', 'seo_title', 'seo_description', 'seo_keywords'];

    public function posts(): HasMany    { return $this->hasMany(Post::class); }
    public function ads(): HasMany      { return $this->hasMany(Ad::class); }
    public function places(): HasMany   { return $this->hasMany(Place::class); }
    public function services(): HasMany { return $this->hasMany(Service::class); }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type)->orderBy('sort_order');
    }
}
