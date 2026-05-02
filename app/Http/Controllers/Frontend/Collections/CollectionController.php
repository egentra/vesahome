<?php

namespace App\Http\Controllers\Frontend\Collections;

use App\Http\Controllers\Controller;
use App\Models\Frontend\Collections\Collection;
use App\Models\Frontend\Products\Product;
use App\Models\Frontend\HaliModelleri\HaliModel;
use App\Models\Frontend\Brands\Brand;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    public function show(string $locale, Collection $collection, Request $request)
    {
        $query = Product::query()
            ->with([
                'category',
                'categories',
                'brand',
                'details' => fn ($q) => $q->with('brand'),
            ])
            ->where('is_active', true)
            ->where('collection_id', $collection->id)
            // details kaydı olmayan ürün gelmesin (shopV1 ile aynı kural)
            ->whereIn('products.id', function ($q) {
                $q->select('product_id')->from('product_details');
            })
            ->distinct();

        // CATEGORY FILTER (shop-v1 ile uyumlu)
        if ($request->filled('category')) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('category', fn($sq) => $sq->where('slug', $request->category))
                    ->orWhereHas('categories', fn($sq) => $sq->where('slug', $request->category));
            });
        }

        // PRICE FILTER (shop-v1 ile uyumlu)
        if ($request->filled('min_price')) {
            $query->whereHas('details', function ($q) use ($request) {
                $q->where(function ($qq) use ($request) {
                    $qq->where('price_try', '>=', $request->min_price)
                        ->orWhere('price_usd', '>=', $request->min_price)
                        ->orWhere('price_eur', '>=', $request->min_price);
                });
            });
        }
        if ($request->filled('max_price')) {
            $query->whereHas('details', function ($q) use ($request) {
                $q->where(function ($qq) use ($request) {
                    $qq->where('price_try', '<=', $request->max_price)
                        ->orWhere('price_usd', '<=', $request->max_price)
                        ->orWhere('price_eur', '<=', $request->max_price);
                });
            });
        }

        // BRAND FILTER (shop-v1 ile uyumlu)
        if ($request->filled('brand')) {
            $query->whereHas(
                'details.brand',
                fn($q) => $q->where('slug', $request->brand)
            );
        }

        $products = $query->paginate(12)->withQueryString();

        // FILTER MENUS (shop-v1 ile uyumlu)
        $categories = HaliModel::active()
            ->orderBy('order')
            ->select('id', 'name', 'slug')
            ->get()
            ->map(function ($cat) {
                return (object) [
                    'id' => $cat->id,
                    'slug' => $cat->slug,
                    'name' => $cat->name_translated,
                ];
            });

        $brands = Brand::active()
            ->ordered()
            ->select('id', 'name', 'slug')
            ->get()
            ->map(function ($brand) {
                return (object) [
                    'id' => $brand->id,
                    'slug' => $brand->slug,
                    'name_translated' => $brand->name_translated,
                ];
            });

        // Collection slug for keeping filter in shop-v1 forms/links
        $collectionSlug = $collection->slug_translated;
        $currentCollection = $collection;

        // Reuse shop-v1 UI with collection context
        return view('shop-v1', compact('products', 'categories', 'brands', 'currentCollection', 'collectionSlug'));
    }
}

