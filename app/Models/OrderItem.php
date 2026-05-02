<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',

        'product_id',
        'product_detail_id',
        'product_size_id',

        // snapshot
        'product_name',
        'product_slug',
        'product_image',
        'sku',

        // size
        'size_label',
        'is_custom_size',
        'custom_width_cm',
        'custom_length_cm',
        'calculated_square_meter',

        // fiyat
        'unit_price_try',
        'unit_price_usd',
        'unit_price_eur',

        'total_price_try',
        'total_price_usd',
        'total_price_eur',

        'currency',

        'quantity',

        'meta',
    ];

    protected $casts = [
        // JSON alanlar
        'product_name' => 'array',
        'product_slug' => 'array',
        'meta' => 'array',

        // boolean
        'is_custom_size' => 'boolean',

        // decimal
        'custom_width_cm' => 'decimal:2',
        'custom_length_cm' => 'decimal:2',
        'calculated_square_meter' => 'decimal:4',

        'unit_price_try' => 'decimal:2',
        'unit_price_usd' => 'decimal:2',
        'unit_price_eur' => 'decimal:2',

        'total_price_try' => 'decimal:2',
        'total_price_usd' => 'decimal:2',
        'total_price_eur' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(\App\Models\Frontend\Products\Product::class);
    }

    public function detail()
    {
        return $this->belongsTo(\App\Models\Frontend\Products\ProductDetail::class, 'product_detail_id');
    }

    public function size()
    {
        return $this->belongsTo(\App\Models\Frontend\Products\ProductSize::class, 'product_size_id');
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER METHODS (ÇOK ÖNEMLİ)
    |--------------------------------------------------------------------------
    */

    public function getUnitPrice(): float
    {
        $currency = strtoupper((string) $this->currency);

        return match ($currency) {
            'TRY' => (float) ($this->unit_price_try ?? 0),
            'EUR' => (float) ($this->unit_price_eur ?? 0),
            'USD' => (float) ($this->unit_price_usd ?? 0),
            default => 0,
        };
    }

    public function getTotalPrice(): float
    {
        $currency = strtoupper((string) $this->currency);

        $total = match ($currency) {
            'TRY' => $this->total_price_try,
            'EUR' => $this->total_price_eur,
            'USD' => $this->total_price_usd,
            default => null,
        };

        if (!is_null($total)) {
            return (float) $total;
        }

        $unit = $this->getUnitPrice();
        $qty = max((int) ($this->quantity ?? 1), 1);
        $square = (float) ($this->calculated_square_meter ?? 0);
        $isCustom = (bool) ($this->is_custom_size ?? false);

        // Legacy kayıtlarda total_price_* boş gelebiliyor, makul fallback hesapla.
        if ($isCustom && $square > 0) {
            return $unit * $square * $qty;
        }

        return $unit * $qty;
    }

    public function getUnitPricePerSquareMeter(): ?float
    {
        $square = (float) ($this->calculated_square_meter ?? 0);
        $isCustom = (bool) ($this->is_custom_size ?? false);

        if ($isCustom && $square > 0) {
            return $this->getUnitPrice();
        }

        $total = $this->getTotalPrice();
        $qty = max((int) ($this->quantity ?? 1), 1);
        $lineSquare = $square * $qty;

        if ($lineSquare <= 0 || $total <= 0) {
            return null;
        }

        return $total / $lineSquare;
    }

    public function getLineSquareMeter(): float
    {
        $square = (float) ($this->calculated_square_meter ?? 0);
        $qty = max((int) ($this->quantity ?? 1), 1);

        if ($square <= 0) {
            return 0;
        }

        return $square * $qty;
    }

    public function getCurrencySymbol(): string
    {
        $currency = strtoupper((string) $this->currency);

        return match ($currency) {
            'TRY' => '₺',
            'EUR' => '€',
            'USD' => '$',
            default => '$',
        };
    }

    public function getFormattedPrice(): string
    {
        return number_format($this->getTotalPrice(), 2) . ' ' . $this->getCurrencySymbol();
    }

    /*
    |--------------------------------------------------------------------------
    | TRANSLATION HELPER
    |--------------------------------------------------------------------------
    */

    public function getNameTranslatedAttribute(): string
    {
        $locale = app()->getLocale();

        if (!is_array($this->product_name)) {
            return $this->product_name ?? '';
        }

        return $this->product_name[$locale]
            ?? $this->product_name['tr']
            ?? reset($this->product_name)
            ?? '';
    }
}
