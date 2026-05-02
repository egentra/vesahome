<?php

namespace App\View\Composers;

use Illuminate\View\View;
use App\Models\Frontend\Cart\Cart;
use App\Models\Frontend\Wishlist\Wishlist;
use Illuminate\Support\Facades\Auth;

class HeaderCartComposer
{
    public function compose(View $view)
    {
        $cartKey = request()->cookie('cart_key');
        $wishlistKey = request()->cookie('wishlist_key');
        $userId = Auth::id();

        $miniCartItems = collect();
        $miniCartTotal = 0;
        $miniCartCount = 0;
        $miniWishlistItems = collect();
        $miniWishlistCount = 0;

        if ($cartKey) {

            $miniCartItems = Cart::with(['product', 'productDetail'])
                ->where('cart_key', $cartKey)
                ->where('status', 'active')
                ->get();

            $miniCartTotal = $miniCartItems->sum('total_price');
            $miniCartCount = $miniCartItems->sum('quantity');
        }

        $wishlistQuery = Wishlist::with(['product', 'productDetail', 'productSize'])
            ->where('status', 'active');

        if ($userId) {
            $wishlistQuery->where('user_id', $userId);
        } elseif ($wishlistKey) {
            $wishlistQuery->where('wishlist_key', $wishlistKey);
        } else {
            $wishlistQuery->whereRaw('1 = 0');
        }

        $miniWishlistItems = $wishlistQuery
            ->latest('id')
            ->take(8)
            ->get();

        $miniWishlistCount = $miniWishlistItems->count();

        // Header view'ına otomatik gönder
        $view->with([
            'miniCartItems' => $miniCartItems,
            'miniCartTotal' => $miniCartTotal,
            'miniCartCount' => $miniCartCount,
            'miniWishlistItems' => $miniWishlistItems,
            'miniWishlistCount' => $miniWishlistCount,
        ]);
    }
}
