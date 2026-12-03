<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ContentBlock extends Model
{
    protected $fillable = [
        'key',
        'type',
        'title_en',
        'title_ar',
        'body_en',
        'body_ar',
        'cta_label_en',
        'cta_label_ar',
        'cta_url',
        'image_path',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function localizedTitle(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $locale === 'ar' ? $this->title_ar : $this->title_en;
    }

    public function localizedBody(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $locale === 'ar' ? $this->body_ar : $this->body_en;
    }

    public function localizedCta(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $locale === 'ar' ? $this->cta_label_ar : $this->cta_label_en;
    }

    public function imageUrl(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        if (str_starts_with($this->image_path, '/') || str_starts_with($this->image_path, 'http')) {
            return $this->image_path;
        }

        return Storage::disk('public')->url($this->image_path);
    }
}
