<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'slug',
        'title_en',
        'title_ar',
        'body_en',
        'body_ar',
        'meta_title_en',
        'meta_title_ar',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    public function localizedTitle(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return $locale === 'ar' ? $this->title_ar : $this->title_en;
    }

    public function localizedBody(?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $locale === 'ar' ? $this->body_ar : $this->body_en;
    }

    public function metaTitle(?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $title = $locale === 'ar' ? $this->meta_title_ar : $this->meta_title_en;

        return $title ?: $this->localizedTitle($locale).' | ORVESSA';
    }
}
