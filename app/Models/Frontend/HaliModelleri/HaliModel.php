<?php

namespace App\Models\Frontend\HaliModelleri;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use App\Models\Frontend\Products\Product;

class HaliModel extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'categories';

    protected $fillable = [
        'parent_id',
        'name',
        'description',
        'slug',
        'type',
        'order',
        'is_active',
        'banner_image',
        'thumbnail',
        'seo_title',
        'seo_description',
        'seo_keywords',
    ];

    protected $casts = [
        'name' => 'array',
        'description' => 'array',
        'slug' => 'array',
        'seo_title' => 'array',
        'seo_description' => 'array',
        'seo_keywords' => 'array',
        'order' => 'integer',
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | ROUTE BINDING
    |--------------------------------------------------------------------------
    */

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function resolveRouteBinding($value, $field = null)
    {
        $locale = app()->getLocale();

        return $this->where("slug->{$locale}", $value)
            ->orWhere("slug->tr", $value)
            ->firstOrFail();
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function parent()
    {
        return $this->belongsTo(static::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(static::class, 'parent_id')->orderBy('order');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }

    public function productsMany()
    {
        return $this->belongsToMany(
            Product::class,
            'category_product',
            'category_id',
            'product_id'
        )->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /*
    |--------------------------------------------------------------------------
    | TRANSLATION HELPER
    |--------------------------------------------------------------------------
    */

    protected function getTranslated(string $field): string
    {
        $locale = App::getLocale();
        $value  = $this->{$field};

        if (!is_array($value)) {
            return (string) $value;
        }

        return $value[$locale]
            ?? $value['tr']
            ?? reset($value)
            ?? '';
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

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

    public function getSeoTitleTranslatedAttribute(): string
    {
        return $this->getTranslated('seo_title');
    }

    public function getSeoDescriptionTranslatedAttribute(): string
    {
        return $this->getTranslated('seo_description');
    }

    public function getSeoKeywordsTranslatedAttribute(): string
    {
        return $this->getTranslated('seo_keywords');
    }

    public function getTypeTranslatedAttribute()
    {
        return match ($this->type) {
            'usage'   => __('ui.category_type_usage'),
            'pattern' => __('ui.category_type_pattern'),
            default   => __('ui.category_type_general'),
        };
    }

    /*
    |--------------------------------------------------------------------------
    | SLUG GENERATION
    |--------------------------------------------------------------------------
    */

    protected static function booted()
    {

        static::creating(function ($model) {

            if (empty($model->slug)) {

                $name = $model->name;

                if (is_array($name)) {

                    $slug = [];

                    foreach ($name as $locale => $value) {
                        $slug[$locale] = Str::slug($value);
                    }

                    $model->slug = $slug;

                } else {

                    $model->slug = [
                        'tr' => Str::slug($name)
                    ];
                }
            }
        });

        static::created(fn() => static::clearMenuCache());
        static::updated(fn() => static::clearMenuCache());
        static::deleted(fn() => static::clearMenuCache());
        static::restored(fn() => static::clearMenuCache());
    }

    /*
    |--------------------------------------------------------------------------
    | CACHE
    |--------------------------------------------------------------------------
    */

    protected static function clearMenuCache()
    {
        $locales = config('locales.supported', ['tr', 'en']);

        foreach ($locales as $loc) {
            Cache::forget('hali_menu_' . $loc);
        }

        Cache::forget('hali_menu_' . config('locales.fallback', 'tr'));
    }

    public function getUrlAttribute()
    {
        $locale = app()->getLocale();

        $segment = config("locales.route_segments.category.$locale");

        $slug = $this->slug[$locale]
            ?? $this->slug[config('app.fallback_locale')]
            ?? null;

        if (!$slug) {
            return '#';
        }

        return route('category.show', [
            'locale' => $locale,
            'segment' => $segment,
            'slug' => $slug
        ]);
    }
}
