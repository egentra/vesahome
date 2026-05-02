<?php

namespace App\Models\Frontend\Wishlist;

use App\Models\Frontend\Products\Product;
use App\Models\Frontend\Products\ProductDetail;
use App\Models\Frontend\Products\ProductSize;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    use HasFactory;

    protected $table = 'wishlists';

    protected $fillable = [
        'user_id',
        'device_id',
        'wishlist_key',
        'status',
        'notify_on_price_drop',
        'product_id',
        'product_detail_id',
        'product_size_id',
        'notes',
        'extra',
        'removed_at',
    ];

    protected $casts = [
        'extra' => 'array',
        'notify_on_price_drop' => 'boolean',
        'removed_at' => 'datetime',
    ];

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
}

