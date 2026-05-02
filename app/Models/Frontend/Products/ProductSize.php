<?php

namespace App\Models\Frontend\Products;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductSize extends Model
{
    use SoftDeletes;

    protected $table = 'product_sizes';

    protected $fillable = [
        'product_id',
        'label',
        'width_cm',
        'height_cm',
        'is_active',
    ];

    protected $casts = [
        'width_cm'  => 'integer',
        'height_cm' => 'integer',
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    public function product()
    {
        return $this->belongsTo(\App\Models\Frontend\Products\Product::class);
    }

    public function cartItems()
    {
        return $this->hasMany(
            \App\Models\Frontend\Cart\Cart::class,
            'product_size_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function getDisplayLabelAttribute(): string
    {
        if ($this->width_cm && $this->height_cm) {
            return "{$this->width_cm}x{$this->height_cm}";
        }

        return $this->label ?? '';
    }
}
