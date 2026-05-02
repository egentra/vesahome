<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coupon extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code',
        'type',
        'value',
        'currency',
        'max_discount_amount',
        'min_cart_amount',
        'usage_limit',
        'usage_per_user',
        'used_count',
        'total_discount_amount',
        'starts_at',
        'expires_at',
        'is_active',
        'description',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'max_discount_amount' => 'decimal:2',
        'min_cart_amount' => 'decimal:2',
        'total_discount_amount' => 'decimal:2',

        'is_active' => 'boolean',

        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
        'description' => 'array',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function usages()
    {
        return $this->hasMany(CouponUsage::class);
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

    // Genel geçerlilik kontrolü
    public function isValid()
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->starts_at && now()->lt($this->starts_at)) {
            return false;
        }

        if ($this->expires_at && now()->gt($this->expires_at)) {
            return false;
        }

        if ($this->usage_limit && $this->used_count >= $this->usage_limit) {
            return false;
        }

        return true;
    }

    // 🔥 ARTIK USER ZORUNLU
    public function isValidForUser(?int $userId)
    {
        // LOGIN ZORUNLU
        if (!$userId) {
            return false;
        }

        // Kullanıcı limit kontrolü
        if ($this->usage_per_user) {
            $count = $this->usages()
                ->where('user_id', $userId)
                ->count();

            if ($count >= $this->usage_per_user) {
                return false;
            }
        }

        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | DISCOUNT CALCULATION
    |--------------------------------------------------------------------------
    */

    public function calculateDiscount(float $cartTotal): float
    {
        // Minimum sepet kontrolü
        if ($this->min_cart_amount && $cartTotal < $this->min_cart_amount) {
            return 0;
        }

        if ($this->type === 'percent') {
            $discount = ($cartTotal * $this->value) / 100;

            if ($this->max_discount_amount) {
                return min($discount, $this->max_discount_amount);
            }

            return $discount;
        }

        // fixed
        return min($this->value, $cartTotal);
    }

    public function getDescription(string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();

        $desc = $this->description ?? [];

        // Eğer array değilse direkt dön
        if (!is_array($desc)) {
            return (string) $desc;
        }

        // Desteklenen diller
        $supportedLocales = ['ar', 'de', 'en', 'it', 'pl', 'ru', 'fr', 'es', 'tr'];

        // 1. Öncelik: istenen locale
        if (!empty($desc[$locale])) {
            return $desc[$locale];
        }

        // 2. Öncelik: İngilizce
        if (!empty($desc['en'])) {
            return $desc['en'];
        }

        // 3. Öncelik: Türkçe
        if (!empty($desc['tr'])) {
            return $desc['tr'];
        }

        // 4. Desteklenen diğer dillerden ilk dolu olan
        foreach ($supportedLocales as $loc) {
            if (!empty($desc[$loc])) {
                return $desc[$loc];
            }
        }

        // 5. Son çare
        return '';
    }

    public function hasDescription(string $locale = null): bool
    {
        $locale = $locale ?? app()->getLocale();

        return !empty($this->description[$locale]);
    }
}
