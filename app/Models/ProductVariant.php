<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'sku',
        'color_en',
        'color_ar',
        'color_hex',
        'image_path',
        'size',
        'stock',
        'price_override',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'stock' => 'integer',
            'price_override' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function price(): float
    {
        return (float) ($this->price_override ?? $this->product->price);
    }

    public function localizedColor(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $locale === 'ar' ? $this->color_ar : $this->color_en;
    }

    public function label(?string $locale = null): string
    {
        $parts = array_filter([$this->localizedColor($locale), $this->size]);

        return implode(' / ', $parts);
    }

    public function inStock(): bool
    {
        return $this->is_active && $this->stock > 0;
    }

    public function imageUrl(): ?string
    {
        return Media::url($this->image_path);
    }
}
