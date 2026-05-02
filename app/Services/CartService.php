<?php

namespace App\Services;

use App\Models\Frontend\Cart\Cart;
use Illuminate\Support\Str;

class CartService
{
    public static function getCart()
    {
        if (!session()->has('device_id')) {
            session()->put('device_id', (string) Str::uuid());
        }

        $userId   = auth()->id();
        $deviceId = session()->get('device_id');

        return Cart::with([
                'product',
                'productDetail',
                'product.category'
            ])
            ->where(function ($q) use ($userId, $deviceId) {
                if ($userId) {
                    $q->where('user_id', $userId);
                } else {
                    $q->where('device_id', $deviceId);
                }
            })
            ->get();
    }
}
