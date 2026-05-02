<?php

namespace App\Models\Frontend\Cart;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use App\Models\Frontend\Products\Product;
use App\Models\Frontend\Products\ProductDetail;
use App\Models\Frontend\Products\ProductSize;

class Cart extends Model
{
    use HasFactory;

    protected $table = 'carts';

    protected $fillable = [
        'user_id',
        'device_id',
        'cart_key',
        'status',
        'currency',
        'product_id',
        'product_detail_id',
        'product_size_id',
        'size',
        'color',
        'is_custom_size',
        'custom_width_cm',
        'custom_length_cm',
        'calculated_square_meter',
        'unit_price',
        'total_price',
        'quantity',
        'extra',
        'applied_width_cm',
    ];

    protected $casts = [
        'extra' => 'array',
        'is_custom_size' => 'boolean',
        'calculated_square_meter' => 'decimal:4',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'quantity' => 'integer',
    ];

    /* ================================
       🔗 RELATIONSHIPS
       ================================ */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function productDetail()
    {
        return $this->belongsTo(ProductDetail::class, 'product_detail_id');
    }

    public function productSize()
    {
        return $this->belongsTo(ProductSize::class, 'product_size_id');
    }


    /* ================================
       🔢 ACCESSORS & HELPERS
       ================================ */

    /**
     * ✔ Sepette görüntülemek için ürün adı
     */
    public function getProductTitleAttribute()
    {
        return $this->product->name ?? 'Undefined Product';
    }

    /**
     * ✔ Varyant bilgisi (renk → beden → özel ölçü)
     */
    public function getVariantAttribute()
    {
        if ($this->is_custom_size) {
            return "{$this->custom_width_cm}×{$this->custom_length_cm} cm";
        }

        if ($this->size) return $this->size;
        if ($this->color) return $this->color;

        return 'Default';
    }

    /**
     * ✔ Ürün görseli (product_details.images → JSON)
     */
    public function getImageAttribute()
    {
        $raw = $this->productDetail->images ?? null;

        // 📌 1) Zaten array ise direkt kullan
        if (is_array($raw)) {
            $images = $raw;
        }
        // 📌 2) String ise JSON decode et
        elseif (is_string($raw)) {
            $images = json_decode($raw, true);
            $images = is_array($images) ? $images : [];
        }
        // 📌 3) Ne string ne array — boş
        else {
            $images = [];
        }

        return $images[0] ?? asset('assets/img/no-image.png');
    }

    /**
     * ✔ Bir satırın toplam fiyatı (adet dahil)
     */
    public function getRowTotalAttribute()
    {
        return $this->total_price;
    }

    public function size()
    {
        return $this->belongsTo(
            \App\Models\Frontend\Products\ProductSize::class,
            'product_size_id'
        );
    }
}
