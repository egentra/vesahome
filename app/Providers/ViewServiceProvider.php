<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\Frontend\Cart\Cart;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer(
            [
                'layouts.main',
                'frontend.product.index',
                'frontend.category.show',
                'includes.filters.*',
                'includes.brands.*',
                // ⚠️ TEST İÇİN GEÇİCİ OLARAK AÇ
                // '*'
            ],
            function ($view) {

                /* ---------------------------------
                 | DEVICE ID GARANTİ ALTINA AL
                 |----------------------------------*/
                if (!session()->has('device_id')) {
                    session()->put('device_id', (string) Str::uuid());
                }

                $userId   = auth()->id();
                $deviceId = session()->get('device_id');

                /* ---------------------------------
                 | CART QUERY
                 |----------------------------------*/
                $cartItems = Cart::with([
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

                $countryCode = app()->getLocale();

                /* ---------------------------------
                 | 🔍 DEBUG LOG (ÇOK ÖNEMLİ)
                 |----------------------------------*/
                Log::info('🛒 NAVBAR CART DEBUG', [
                    'view'        => $view->getName(),
                    'user_id'     => $userId,
                    'device_id'   => $deviceId,
                    'cart_count'  => $cartItems->count(),
                    'cart_sum'    => $cartItems->sum('quantity'),
                    'cart_items'  => $cartItems->toArray(),
                ]);

                /* ---------------------------------
                 | VIEW SHARE
                 |----------------------------------*/
                $view->with([
                    'cartItems'   => $cartItems,
                    'cartCount'   => $cartItems->sum('quantity'),
                    'countryCode' => $countryCode,
                ]);
            }
        );
    }
}
