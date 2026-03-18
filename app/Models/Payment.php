<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Payment extends Model
{
    protected $fillable = [
        'user_id', 'payable_type', 'payable_id', 'tariff_id',
        'amount', 'currency', 'status',
        'provider', 'provider_payment_id', 'payment_url', 'provider_data',
        'paid_at', 'expires_at',
    ];

    protected $casts = [
        'amount'        => 'decimal:2',
        'provider_data' => 'array',
        'paid_at'       => 'datetime',
        'expires_at'    => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payable(): MorphTo
    {
        return $this->morphTo();
    }

    public function tariff(): BelongsTo
    {
        return $this->belongsTo(ServiceTariff::class, 'tariff_id');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    // Пометить как оплаченный (вызывается из webhook платёжной системы)
    public function markAsPaid(array $providerData = []): void
    {
        $this->update([
            'status'        => 'paid',
            'paid_at'       => now(),
            'provider_data' => array_merge($this->provider_data ?? [], $providerData),
        ]);

        // Публикуем привязанный объект
        if ($this->payable && method_exists($this->payable, 'publishAfterPayment')) {
            $this->payable->publishAfterPayment($this);
        }
    }
}
