<?php
// ============================================================
// app/Models/Service.php
// ============================================================

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Service extends Model
{
    protected $fillable = [
        'user_id', 'category_id', 'title', 'slug', 'description',
        'contact_name', 'contact_phone', 'contact_email',
        'seo_title', 'seo_description', 'seo_keywords',
        'website', 'images', 'is_active',
        'status', 'tariff_id', 'published_at', 'expires_at',
        'reject_reason', 'moderated_by', 'moderated_at',
    ];

    protected $casts = [
        'images'       => 'array',
        'is_active'    => 'boolean',
        'published_at' => 'datetime',
        'expires_at'   => 'datetime',
        'moderated_at' => 'datetime',
    ];

    public function category(): BelongsTo { return $this->belongsTo(Category::class); }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tariff(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(ServiceTariff::class, 'tariff_id');
    }

    public function payments(): \Illuminate\Database\Eloquent\Relations\MorphMany
    {
        return $this->morphMany(Payment::class, 'payable');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'published')
                     ->where('is_active', true)
                     ->where(fn($q) => $q->whereNull('expires_at')
                                         ->orWhere('expires_at', '>', now()))
                     ->orderByDesc('created_at');
    }

    // Вызывается автоматически после успешной оплаты
    public function publishAfterPayment(Payment $payment): void
    {
        $this->update([
            'status'       => 'published',
            'is_active'    => true,
            'published_at' => now(),
            'expires_at'   => now()->addDays($payment->tariff->duration_days ?? 30),
        ]);
    }

    public function isOwnedBy(User $user): bool
    {
        return $this->user_id === $user->id;
    }
}
