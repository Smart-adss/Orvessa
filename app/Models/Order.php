<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUSES = [
        'pending',
        'confirmed',
        'shipped',
        'delivered',
        'cancelled',
    ];

    protected $fillable = [
        'number',
        'user_id',
        'status',
        'payment_method',
        'customer_name',
        'customer_email',
        'customer_phone',
        'governorate',
        'city',
        'address_line',
        'building',
        'apartment',
        'postal_code',
        'notes',
        'promo_code',
        'subtotal',
        'discount',
        'shipping_fee',
        'total',
        'currency',
        'locale',
        'confirmed_at',
        'shipped_at',
        'delivered_at',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'shipping_fee' => 'decimal:2',
            'total' => 'decimal:2',
            'confirmed_at' => 'datetime',
            'shipped_at' => 'datetime',
            'delivered_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function markStatus(string $status): void
    {
        $this->status = $status;

        match ($status) {
            'confirmed' => $this->confirmed_at = now(),
            'shipped' => $this->shipped_at = now(),
            'delivered' => $this->delivered_at = now(),
            'cancelled' => $this->cancelled_at = now(),
            default => null,
        };

        $this->save();
    }

    protected static function booted(): void
    {
        static::updating(function (Order $order): void {
            if (! $order->isDirty('status')) {
                return;
            }

            match ($order->status) {
                'confirmed' => $order->confirmed_at ??= now(),
                'shipped' => $order->shipped_at ??= now(),
                'delivered' => $order->delivered_at ??= now(),
                'cancelled' => $order->cancelled_at ??= now(),
                default => null,
            };
        });
    }
}

