<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'slug',
        'sku',
        'name_en',
        'name_ar',
        'description_en',
        'description_ar',
        'care_en',
        'care_ar',
        'price',
        'compare_at_price',
        'is_featured',
        'is_new',
        'is_active',
        'meta_title_en',
        'meta_title_ar',
        'meta_description_en',
        'meta_description_ar',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'is_featured' => 'boolean',
            'is_new' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function collections(): BelongsToMany
    {
        return $this->belongsToMany(Collection::class)->withPivot('sort_order');
    }

    public function primaryImage(): ?ProductImage
    {
        return $this->images->firstWhere('is_primary', true) ?? $this->images->first();
    }

    public function localizedName(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'ar' ? $this->name_ar : $this->name_en;
    }

    public function localizedDescription(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $locale === 'ar' ? $this->description_ar : $this->description_en;
    }

    public function localizedCare(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $locale === 'ar' ? $this->care_ar : $this->care_en;
    }

    public function metaTitle(?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $title = $locale === 'ar' ? $this->meta_title_ar : $this->meta_title_en;

        return $title ?: $this->localizedName($locale).' | ORVESSA';
    }

    public function metaDescription(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return ($locale === 'ar' ? $this->meta_description_ar : $this->meta_description_en)
            ?: $this->localizedDescription($locale);
    }

    public function formattedPrice(): string
    {
        return number_format((float) $this->price, 0).' EGP';
    }

    public function availableColors(): array
    {
        return $this->variants
            ->where('is_active', true)
            ->unique(fn (ProductVariant $v) => $v->color_en.'|'.$v->color_hex)
            ->values()
            ->all();
    }

    public function availableSizes(): array
    {
        return $this->variants
            ->where('is_active', true)
            ->pluck('size')
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}
