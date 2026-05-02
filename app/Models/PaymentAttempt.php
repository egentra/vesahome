<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'provider',
        'merchant_oid',
        'status',
        'amount_minor',
        'currency',
        'locale',
        'test_mode',
        'request_payload',
        'response_payload',
        'callback_payload',
        'failed_reason_code',
        'failed_reason_msg',
        'paid_at',
        'failed_at',
    ];

    protected $casts = [
        'test_mode' => 'boolean',
        'paid_at' => 'datetime',
        'failed_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
