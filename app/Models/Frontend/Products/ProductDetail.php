<?php

namespace App\Models\Frontend\Products;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use App\Support\CommerceCurrency;

class ProductDetail extends Model
{
    use HasFactory;

    protected $table = 'product_details';

    protected $fillable = [
        'product_id',
        'category_id',
        'brand_id',
        'sku',
        'price_try',
        'price_usd',
        'price_eur',
        'discount_price_try',
        'discount_price_usd',
        'discount_price_eur',
        'discount_expires_at',
        'images',
        'ar_glb_url',
        'ar_usdz_url',
        'tags',
        'size',
        'stock',
        'rating_avg',
        'rating_count',
    ];

    /*
    |--------------------------------------------------------------------------
    | Casts
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'images' => 'array',
        'tags' => 'array',
        'discount_expires_at' => 'datetime',
        'rating_avg' => 'float',
        'rating_count' => 'integer',
        'stock' => 'integer',

        'price_try' => 'float',
        'price_usd' => 'float',
        'price_eur' => 'float',
        'discount_price_try' => 'float',
        'discount_price_usd' => 'float',
        'discount_price_eur' => 'float',
    ];

    /*
    |--------------------------------------------------------------------------
    | İlişkiler
    |--------------------------------------------------------------------------
    */

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function category()
    {
        return $this->belongsTo(
            \App\Models\Frontend\HaliModelleri\HaliModel::class,
            'category_id'
        );
    }

    public function comments()
    {
        return $this->hasMany(
            \App\Models\Frontend\Products\ProductComment::class,
            'product_detail_id'
        );
    }

    public function brand()
    {
        return $this->belongsTo(
            \App\Models\Frontend\Brands\Brand::class,
            'brand_id'
        );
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
    | Para Birimi & Fiyat
    |--------------------------------------------------------------------------
    */

    public function getActiveCurrency(): string
    {
        return CommerceCurrency::current();
    }

    public function getPrice(): ?float
    {
        return match ($this->getActiveCurrency()) {
            'TRY' => $this->price_try,
            'EUR' => $this->price_eur,
            'USD' => $this->price_usd,
            default => $this->price_usd,
        };
    }

    public function getDiscountPrice(): ?float
    {
        if (!$this->isDiscountActive()) {
            return null;
        }

        return match ($this->getActiveCurrency()) {
            'TRY' => $this->discount_price_try,
            'EUR' => $this->discount_price_eur,
            'USD' => $this->discount_price_usd,
            default => null,
        };
    }

    public function isDiscountActive(): bool
    {
        return $this->discount_expires_at
            && Carbon::parse($this->discount_expires_at)->isFuture();
    }

    public function getPriceAttribute(): ?float
    {
        return $this->getPrice();
    }

    public function getDiscountPriceAttribute(): ?float
    {
        return $this->getDiscountPrice();
    }

    public function getDiscountPercentAttribute(): ?int
    {
        $base = $this->getPrice();
        $disc = $this->getDiscountPrice();

        if (!$base || !$disc || $base <= 0) {
            return null;
        }

        return (int) round(100 - ($disc / $base) * 100);
    }

    /*
    |--------------------------------------------------------------------------
    | Görsel Yardımcıları
    |--------------------------------------------------------------------------
    */

    public function getMainImage(): ?string
    {
        $images = $this->images;

        if ($images instanceof Collection) {
            $images = $images->toArray();
        }

        if (is_array($images)) {
            $first = reset($images);

            if (is_array($first)) {
                $first = $first['url'] ?? reset($first) ?? null;
            }

            return is_string($first) && $first !== '' ? $first : null;
        }

        return null;
    }

    public function getImageUrlAttribute(): string
    {
        $path = $this->getMainImage();

        return is_string($path) && $path !== ''
            ? asset($path)
            : asset('assets/img/shortcode/product-card/pdct-01.jpg');
    }

    /*
    |--------------------------------------------------------------------------
    | Etiketler
    |--------------------------------------------------------------------------
    */

    public function getTagList(): array
    {
        return is_array($this->tags) ? $this->tags : [];
    }

    public function getCurrencySymbol(): string
    {
        return match ($this->getActiveCurrency()) {
            'TRY' => '₺',
            'EUR' => '€',
            'USD' => '$',
            default => '$',
        };
    }

    public function cartItems()
    {
        return $this->hasMany(
            \App\Models\Frontend\Cart\Cart::class,
            'product_detail_id'
        );
    }

    public function getTagsTranslatedAttribute(): array
    {
        $locale = app()->getLocale();
        $value  = $this->tags;

        // Eğer string gelirse decode et
        if (is_string($value)) {
            $value = json_decode($value, true);
        }

        if (!is_array($value)) {
            return [];
        }

        $tags = $value[$locale]
            ?? $value['tr']
            ?? reset($value)
            ?? [];

        // Eğer string ise array'e çevir
        if (is_string($tags)) {
            return [$tags];
        }

        if (!is_array($tags)) {
            return [];
        }

        return $tags;
    }
}
