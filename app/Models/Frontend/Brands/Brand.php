<?php

namespace App\Models\Frontend\Brands;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class Brand extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'brands';

    protected $fillable = [
        'name',
        'logo',
        'origin',
        'origin_country_code',
        'slug',
        'order',
        'is_active',
    ];

    protected $casts = [
        'order'     => 'integer',
        'is_active' => 'boolean',
        'name'      => 'array', // çok dilli JSON desteği
    ];

    /**
     * Bu alanlar model -> array/JSON dönüşümünde otomatik eklenir
     */
    protected $appends = ['logo_url', 'display_name', 'name_translated'];

    /**
     * Boot: otomatik slug üretimi.
     */
    protected static function booted()
    {
        static::creating(function (self $model) {
            if (empty($model->slug) && !empty($model->name)) {
                $model->slug = static::generateUniqueSlug(is_array($model->name) ? reset($model->name) : $model->name);
            }
        });

        static::updating(function (self $model) {
            if (empty($model->slug) && !empty($model->name)) {
                $model->slug = static::generateUniqueSlug(is_array($model->name) ? reset($model->name) : $model->name, $model->id);
            }
        });
    }

    protected static function generateUniqueSlug(?string $base, ?int $ignoreId = null): string
    {
        $base = trim((string) ($base ?: 'brand'));
        $baseSlug = Str::slug($base) ?: 'brand';
        $slug = $baseSlug;
        $i = 1;

        while (static::withTrashed()
            ->when($ignoreId, fn($q) => $q->where('id', '<>', $ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }

        return $slug;
    }

    public function getLogoUrlAttribute(): ?string
    {
        $logo = $this->attributes['logo'] ?? null;
        if (!$logo) {
            return null;
        }

        if (filter_var($logo, FILTER_VALIDATE_URL)) {
            return $logo;
        }

        try {
            if (Storage::disk('public')->exists($logo)) {
                $relative = Storage::disk('public')->url($logo);
                return URL::to($relative);
            }
        } catch (\Throwable $e) {
        }

        $clean = ltrim($logo, '/');
        return asset('storage/' . $clean);
    }

    public function getDisplayNameAttribute(): string
    {
        $name = $this->getNameTranslatedAttribute();
        if (!empty($name)) {
            return $name;
        }
        return Str::title(str_replace('-', ' ', $this->attributes['slug'] ?? ''));
    }

    /**
     * Çok dilli name çözümlemesi
     */
    public function getNameTranslatedAttribute(): string
    {
        $name = $this->attributes['name'] ?? null;

        if (is_array($name)) {
            $locale = app()->getLocale();
            return $name[$locale] ?? reset($name) ?? '';
        }

        if (is_string($name)) {
            $v = trim($name);
            $v = preg_replace('/^([\'"])(.*)\\1$/u', '$2', $v) ?? $v;
            return $v;
        }

        return '';
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc')->orderBy('name', 'asc');
    }

    public function logoImgTag(string $alt = null, array $attrs = []): string
    {
        $url = $this->logo_url;
        $alt = $alt ?: ($this->getNameTranslatedAttribute() ?: 'brand-logo');
        $attrString = '';
        foreach ($attrs as $k => $v) {
            $attrString .= ' ' . $k . '="' . e($v) . '"';
        }
        if (!$url) {
            return '<span class="badge bg-secondary">Logo yok</span>';
        }
        return '<img src="' . e($url) . '" alt="' . e($alt) . '"' . $attrString . '>';
    }
}
