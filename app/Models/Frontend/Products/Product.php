<?php

namespace App\Models\Frontend\Products;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'products';

    protected $fillable = [
        'category_id',
        'collection_id',
        'name',
        'slug',
        'description',
        'is_active',
        'ar_generation_status',
        'ar_last_error',
        'ar_generated_at',
    ];

    /*
    |--------------------------------------------------------------------------
    | Casts
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'is_active'   => 'boolean',
        'name'        => 'array',
        'slug'        => 'array',
        'description' => 'array',
        'ar_generated_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | İlişkiler
    |--------------------------------------------------------------------------
    */

    public function category()
    {
        return $this->belongsTo(
            \App\Models\Frontend\HaliModelleri\HaliModel::class,
            'category_id'
        );
    }

    public function categories()
    {
        return $this->belongsToMany(
            \App\Models\Frontend\HaliModelleri\HaliModel::class,
            'category_product',
            'product_id',
            'category_id'
        )->withTimestamps();
    }

    public function details()
    {
        return $this->hasMany(ProductDetail::class);
    }

    public function firstDetail()
    {
        return $this->hasOne(ProductDetail::class)->latestOfMany();
    }

    public function comments()
    {
        return $this->hasManyThrough(
            ProductComment::class,
            ProductDetail::class,
            'product_id',
            'product_detail_id',
            'id',
            'id'
        );
    }

    public function brand()
    {
        return $this->hasOneThrough(
            \App\Models\Frontend\Brands\Brand::class,
            ProductDetail::class,
            'product_id',
            'id',
            'id',
            'brand_id'
        );
    }

    public function sizes()
    {
        return $this->hasMany(ProductSize::class);
    }

    public function cartItems()
    {
        return $this->hasMany(\App\Models\Frontend\Cart\Cart::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scope'lar
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeSearch($query, $term)
    {
        $locale = app()->getLocale();

        return $query->where("name->$locale", 'like', "%{$term}%");
    }

    /*
    |--------------------------------------------------------------------------
    | Route Binding (Locale Bazlı Slug)
    |--------------------------------------------------------------------------
    */

    public function resolveRouteBinding($value, $field = null)
    {
        if (is_numeric($value)) {
            return $this->whereKey((int) $value)->firstOrFail();
        }

        $locale = request()->route('locale')
            ?? app()->getLocale();

        return $this->where("slug->$locale", $value)->firstOrFail();
    }

    /*
    |--------------------------------------------------------------------------
    | Slug Otomatik Oluşturma
    |--------------------------------------------------------------------------
    */

    protected static function booted()
    {
        static::creating(function ($model) {

            if (is_array($model->name)) {

                $slugArray = [];

                foreach ($model->name as $locale => $value) {
                    $slugArray[$locale] = Str::slug($value);
                }

                $model->slug = $slugArray; // ✅ Tek seferde assign
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Ortalama Puan
    |--------------------------------------------------------------------------
    */

    public function getAverageRatingAttribute(): float
    {
        $avg = $this->comments()
            ->where('approved', true)
            ->avg('rating');

        return round($avg ?? 0, 2);
    }

    public function getTotalCommentsAttribute(): int
    {
        return $this->comments()
            ->where('approved', true)
            ->count();
    }

    /*
    |--------------------------------------------------------------------------
    | Görsel & Fiyat Yardımcıları
    |--------------------------------------------------------------------------
    */

    public function getMainImageAttribute(): string
    {
        $detail = $this->firstDetail ?? $this->details()->first();

        return $detail?->image_url
            ?? asset('assets/img/shortcode/product-card/pdct-01.jpg');
    }

    public function getDisplayPriceAttribute(): ?float
    {
        $detail = $this->firstDetail ?? $this->details()->first();
        return $detail?->getPrice();
    }

    public function getDisplayDiscountPriceAttribute(): ?float
    {
        $detail = $this->firstDetail ?? $this->details()->first();
        return $detail?->getDiscountPrice();
    }

    /*
    |--------------------------------------------------------------------------
    | Çok Dilli Accessor'lar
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

    public function getCategoryNamesAttribute(): string
    {
        $names = $this->relationLoaded('categories')
            ? $this->categories->pluck('name_translated')->filter()->values()->all()
            : [];

        if (!empty($names)) {
            return implode(', ', $names);
        }

        return $this->category?->name_translated ?? '';
    }

    /*
    |--------------------------------------------------------------------------
    | Genel Çeviri Helper
    |--------------------------------------------------------------------------
    */

    protected function getTranslated(string $field): string
    {
        $locale = app()->getLocale();
        $value  = $this->{$field};

        if (!is_array($value)) {
            return $value ?? '';
        }

        return $value[$locale]
            ?? $value['tr']
            ?? reset($value)
            ?? '';
    }

    /*
    |--------------------------------------------------------------------------
    | Primary Detail
    |--------------------------------------------------------------------------
    */

    public function getPrimaryDetailAttribute()
    {
        return $this->details->first();
    }

    public function detail()
    {
        return $this->hasOne(
            \App\Models\Frontend\Products\ProductDetail::class,
            'product_id'
        );
    }

    public function aiSeo()
    {
        return $this->hasOne(\App\Models\ProductAiSeo::class);
    }


}
