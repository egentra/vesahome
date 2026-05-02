<?php

namespace App\Models\Frontend\Collections;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use App\Models\Frontend\Brands\Brand;

class Collection extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'collections';

    protected $fillable = [
        'brand_id',
        'name',
        'slug',
        'description',
        'image',
        'allow_cutting',
        'order',
        'is_active',
    ];

    protected $casts = [
        'brand_id'      => 'integer',
        'allow_cutting' => 'boolean',
        'order'         => 'integer',
        'is_active'     => 'boolean',
        'name'          => 'array',
        'slug'          => 'array',
        'description'   => 'array',
    ];

    // JSON çıktısına eklenecek accessors
    protected $appends = ['image_url', 'display_name', 'name_translated', 'description_translated'];

    /**
     * Boot: slug otomatik üretimi
     */
    protected static function booted()
    {
        static::creating(function (self $model) {
            if (empty($model->slug) && !empty($model->name)) {
                $model->slug = static::generateUniqueSlugArray($model->name);
            }
        });

        static::updating(function (self $model) {
            if (empty($model->slug) && !empty($model->name)) {
                $model->slug = static::generateUniqueSlugArray($model->name, $model->id);
            }
        });
    }

    /**
     * Çok dilli slug üretimi (withTrashed kontrolü ile).
     * - name array ise her locale için ayrı slug üretir
     * - name string ise yalnızca 'tr' doldurur
     */
    public static function generateUniqueSlugArray(array|string|null $name, ?int $ignoreId = null): array
    {
        $supported = config('locales.supported', ['tr', 'en']);
        $baseLocale = config('locales.admin_input_locale', 'tr');
        $nameArr = is_array($name) ? $name : [$baseLocale => (string) ($name ?? '')];

        $out = [];
        foreach ($supported as $locale) {
            $base = trim((string) ($nameArr[$locale] ?? $nameArr[$baseLocale] ?? reset($nameArr) ?? 'collection'));
            $baseSlug = Str::slug($base) ?: 'collection';
            $out[$locale] = static::ensureUniqueSlugForLocale($locale, $baseSlug, $ignoreId);
        }

        return $out;
    }

    public static function ensureUniqueSlugForLocale(string $locale, string $baseSlug, ?int $ignoreId = null): string
    {
        $slug = $baseSlug;
        $i = 1;
        while (static::withTrashed()
            ->when($ignoreId, fn ($q) => $q->where('id', '<>', $ignoreId))
            ->where("slug->$locale", $slug)
            ->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }
        return $slug;
    }

    /**
     * İlişkiler
     */
    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function sizes()
    {
        return $this->hasMany(CollectionSize::class, 'collection_id')->orderBy('order', 'asc');
    }

    /**
     * image full URL (mutlak)
     */
    public function getImageUrlAttribute(): ?string
    {
        $image = $this->attributes['image'] ?? null;
        if (!$image) return null;

        if (filter_var($image, FILTER_VALIDATE_URL)) {
            return $image;
        }

        try {
            if (Storage::disk('public')->exists($image)) {
                $relative = Storage::disk('public')->url($image);
                return URL::to($relative);
            }
        } catch (\Throwable $e) {
            // fallback
        }

        $clean = ltrim($image, '/');
        return asset('storage/' . $clean);
    }

    /**
     * display_name: name yoksa slug bazlı insan okunur isim
     */
    public function getDisplayNameAttribute(): string
    {
        $name = $this->getNameTranslatedAttribute();
        if ($name !== '') {
            return $name;
        }
        $slug = $this->getSlugTranslatedAttribute();
        return Str::title(str_replace('-', ' ', $slug));
    }

    public function getNameTranslatedAttribute(): string
    {
        return $this->getTranslated('name');
    }

    public function getDescriptionTranslatedAttribute(): string
    {
        return $this->getTranslated('description');
    }

    public function getSlugTranslatedAttribute(): string
    {
        return $this->getTranslated('slug');
    }

    protected function getTranslated(string $field): string
    {
        $locale = app()->getLocale();
        $value = $this->{$field};

        if (!is_array($value)) {
            return is_string($value) ? $value : '';
        }

        return (string) (
            $value[$locale]
            ?? $value[config('locales.admin_input_locale', 'tr')]
            ?? $value['tr']
            ?? reset($value)
            ?? ''
        );
    }

    public function resolveRouteBinding($value, $field = null)
    {
        if (is_numeric($value)) {
            return $this->whereKey((int) $value)->firstOrFail();
        }

        $locale = request()->route('locale') ?? app()->getLocale();
        $fallback = config('locales.admin_input_locale', 'tr');

        return $this->where(function ($q) use ($locale, $fallback, $value) {
            $q->where("slug->$locale", $value)
              ->orWhere("slug->$fallback", $value)
              ->orWhere("slug->tr", $value);
        })->firstOrFail();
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
        return $query->orderBy('order', 'asc');
    }
}
