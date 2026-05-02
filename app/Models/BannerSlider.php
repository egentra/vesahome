<?php

namespace App\Models;

use App\Support\CommerceCurrency;
use Illuminate\Database\Eloquent\Model;

class BannerSlider extends Model
{
    protected $table = 'banner_sliders';

    protected $fillable = [
        'year',
        'season_image',
        'title',
        'description',
        'button_text',
        'button_link',
        'product_link',
        'banner_image',
        'product_name',
        'price',
        'discount_percent',
        'discount_label',
        'theme_color',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'title' => 'array',
        'description' => 'array',
        'button_text' => 'array',
        'button_link' => 'array',
        'product_link' => 'array',
        'product_name' => 'array',
        'price' => 'array',
        'discount_label' => 'array',

        'sort_order' => 'integer',
        'discount_percent' => 'integer',
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    /*
    |--------------------------------------------------------------------------
    | Helper Methods (Localization)
    |--------------------------------------------------------------------------
    */

    public function getTitle($locale = null)
    {
        $locale = $locale ?? app()->getLocale();

        return $this->title[$locale]
            ?? $this->title['tr']
            ?? null;
    }

    public function getDescription($locale = null)
    {
        $locale = $locale ?? app()->getLocale();

        return $this->description[$locale]
            ?? $this->description['tr']
            ?? null;
    }

    public function getButtonText($locale = null)
    {
        $locale = $locale ?? app()->getLocale();

        return $this->button_text[$locale]
            ?? $this->button_text['tr']
            ?? 'Shop Now';
    }

    public function getButtonLink($locale = null)
    {
        $locale = $locale ?? app()->getLocale();

        return $this->button_link[$locale]
            ?? $this->button_link['tr']
            ?? '#';
    }

    public function getProductName($locale = null)
    {
        $locale = $locale ?? app()->getLocale();

        return $this->product_name[$locale]
            ?? $this->product_name['tr']
            ?? null;
    }

    public function getProductLink($locale = null)
    {
        $locale = $locale ?? app()->getLocale();
        $links = $this->product_link;
        if (! is_array($links)) {
            return null;
        }

        return $links[$locale]
            ?? $links['tr']
            ?? null;
    }

    public function getDiscountLabel($locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();
        $labels = $this->discount_label;
        if (! is_array($labels)) {
            return null;
        }

        $v = $labels[$locale] ?? $labels['tr'] ?? null;

        return $v !== null && $v !== '' ? (string) $v : null;
    }

    public function href(?string $raw): string
    {
        if ($raw === null || $raw === '') {
            return '#';
        }
        $t = ltrim($raw);
        if (str_starts_with(strtolower($t), 'javascript:') || str_starts_with(strtolower($t), 'data:')) {
            return '#';
        }
        if (preg_match('#^https?://#i', $t)) {
            return $t;
        }

        return url($t);
    }

    /*
    |--------------------------------------------------------------------------
    | Currency Helper
    |--------------------------------------------------------------------------
    */

    public function getPrice($currency = null)
    {
        $currency = strtolower($currency ?? CommerceCurrency::current());

        return $this->price[$currency]
            ?? $this->price['try']
            ?? null;
    }
}
