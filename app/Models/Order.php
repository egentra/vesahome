<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'order_number',

        // fiyatlar
        'subtotal',
        'discount_total',
        'shipping_total',
        'grand_total',
        'currency',
        'exchange_rate',

        // kupon
        'coupon_code',
        'coupon_discount',

        // billing
        'billing_name',
        'billing_email',
        'billing_phone',
        'billing_country',
        'billing_city',
        'billing_address',
        'billing_zip',

        // shipping
        'is_shipping_different',
        'shipping_name',
        'shipping_country',
        'shipping_city',
        'shipping_address',
        'shipping_zip',

        // ödeme
        'payment_method',
        'payment_status',

        // durum
        'status',
        'order_locale',
        'approved_at',
        'shipped_at',
        'delivered_at',
        'shipping_tracking_number',

        // diğer
        'ip_address',
        'notes',
    ];

    protected $casts = [
        'is_shipping_different' => 'boolean',
        'subtotal' => 'decimal:2',
        'discount_total' => 'decimal:2',
        'shipping_total' => 'decimal:2',
        'grand_total' => 'decimal:2',
        'coupon_discount' => 'decimal:2',
        'exchange_rate' => 'decimal:4',
        'approved_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    // Kullanıcı
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Sipariş ürünleri (birazdan yazacağız)
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function paymentAttempts()
    {
        return $this->hasMany(PaymentAttempt::class);
    }

    /*
    |--------------------------------------------------------------------------
    | AUTO ORDER NUMBER
    |--------------------------------------------------------------------------
    */

    protected static function booted()
    {
        static::creating(function ($order) {
            if (!$order->order_number) {
                $order->order_number = self::generateOrderNumber();
            }
        });
    }

    public static function generateOrderNumber()
    {
        return 'ORD-' . strtoupper(Str::random(10));
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER METHODS
    |--------------------------------------------------------------------------
    */

    public function isPaid()
    {
        return $this->payment_status === 'paid';
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }
}
