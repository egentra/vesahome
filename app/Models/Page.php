<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'key',
        'template',
        'hero_title',
        'hero_breadcrumb',
        'story_title',
        'story_body',
        'why_title',
        'why_text',
        'trusted_title',
        'trusted_text',
        'hero_image',
        'slider_images',
        'video_bg_image',
        'video_url',
        'is_active',
    ];

    protected $casts = [
        'hero_title' => 'array',
        'hero_breadcrumb' => 'array',
        'story_title' => 'array',
        'story_body' => 'array',
        'why_title' => 'array',
        'why_text' => 'array',
        'trusted_title' => 'array',
        'trusted_text' => 'array',
        'slider_images' => 'array',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function t(string $field, ?string $locale = null, ?string $fallbackLocale = null): ?string
    {
        $locale = $locale ?: app()->getLocale();
        $fallbackLocale = $fallbackLocale ?: config('locales.fallback', config('app.fallback_locale', 'en'));

        $value = $this->getAttribute($field);

        if (is_string($value)) {
            return $value;
        }

        if (!is_array($value)) {
            return null;
        }

        return $value[$locale]
            ?? $value[$fallbackLocale]
            ?? (count($value) ? (string) array_values($value)[0] : null);
    }
}

