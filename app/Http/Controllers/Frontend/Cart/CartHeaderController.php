<?php

namespace App\Http\Controllers\Frontend\Cart;

use App\Http\Controllers\Controller;
use App\Services\CartService;

class CartHeaderController extends Controller
{
    public function __invoke(string $locale)
    {
        // Locale middleware zaten app()->setLocale($locale) yaptı
        // Burada ekstra işlem yapmıyoruz

        $items = CartService::getCart();

        return response()->json([
            'count' => $items->sum('quantity'),

            'subtotal' => $this->formatPrice(
                $items->sum('total_price')
            ),

            'items' => $items->map(function ($item) {
                return [
                    'id'      => $item->id,
                    'title'   => $item->product_title,
                    'image'   => $item->image,
                    'url'     => route(
                        'product-details',
                        [
                            'locale' => app()->getLocale(),
                            'title'  => $item->product?->slug
                        ]
                    ),
                    'variant' => $this->variantText($item),
                    'price'   => $this->formatPrice($item->unit_price),
                    'qty'     => $item->quantity,
                ];
            })->values(),
        ]);
    }

    private function formatPrice(float $price): string
    {
        return app()->getLocale() === 'tr'
            ? '₺' . number_format($price, 2, ',', '.')
            : '$' . number_format($price, 2);
    }

    private function variantText($item): string
    {
        $parts = [];

        if ($item->productDetail?->size) {
            $parts[] = $item->productDetail->size;
        }

        if ($item->productDetail?->color) {
            $parts[] = $item->productDetail->color;
        }

        return implode(' / ', $parts);
    }
}
