<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceTariff extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'description',
        'duration_days', 'price',
        'is_featured', 'is_top', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'price'       => 'decimal:2',
        'is_featured' => 'boolean',
        'is_top'      => 'boolean',
        'is_active'   => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'tariff_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function getIsFreeAttribute(): bool
    {
        return $this->price == 0;
    }

    public function getPriceFormattedAttribute(): string
    {
        return $this->price == 0
            ? 'Бесплатно'
            : number_format($this->price, 0, '.', ' ') . ' ₽';
    }
}
