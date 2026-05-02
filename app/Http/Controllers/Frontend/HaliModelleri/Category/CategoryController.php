<?php

namespace App\Http\Controllers\Frontend\HaliModelleri\Category;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Frontend\HaliModelleri\HaliModel;
use App\Models\Frontend\Products\Product;

class CategoryController extends Controller
{

    /**
     * TÜM KATEGORİLER
     * /{locale}/kategoriler
     */
    public function index($locale, $segment)
    {
        $categories = HaliModel::active()
            ->with('children')
            ->orderBy('parent_id')
            ->orderBy('order')
            ->get();

        return view('frontend.category.index', compact('categories'));
    }


    /**
     * TEK KATEGORİ
     * /{locale}/kategori/{slug}
     */
    public function show($locale, $segment, $slug, Request $request)
    {
        $locale = app()->getLocale();

        $category = HaliModel::active()
            ->where("slug->{$locale}", $slug)
            ->orWhere("slug->tr", $slug)
            ->with(['children','parent'])
            ->firstOrFail();

        $query = Product::with(['detail','brand','category','categories'])
            ->where('is_active',1)
            ->where(function ($q) use ($category) {
                $q->where('category_id', $category->id)
                    ->orWhereHas('categories', function ($sq) use ($category) {
                        $sq->where('categories.id', $category->id);
                    });
            });

        if ($request->filled('min_price')) {
            $query->whereHas('detail', function ($q) use ($request) {
                $q->where(function ($qq) use ($request) {
                    $qq->where('price_try','>=',$request->min_price)
                    ->orWhere('price_usd','>=',$request->min_price)
                    ->orWhere('price_eur','>=',$request->min_price);
                });
            });
        }

        if ($request->filled('max_price')) {
            $query->whereHas('detail', function ($q) use ($request) {
                $q->where(function ($qq) use ($request) {
                    $qq->where('price_try','<=',$request->max_price)
                    ->orWhere('price_usd','<=',$request->max_price)
                    ->orWhere('price_eur','<=',$request->max_price);
                });
            });
        }

        if ($request->filled('brand')) {
            $query->whereHas('detail.brand', function ($q) use ($request) {
                $q->where('slug',$request->brand);
            });
        }

        $products = $query->paginate(15);

        $seo = [
            'title' => $category->seo_title_translated ?: $category->name_translated,
            'description' => $category->seo_description_translated ?: strip_tags($category->description_translated),
            'keywords' => $category->seo_keywords_translated,
            'banner_image' => $category->banner_image,
        ];

        return view('frontend.category.show', compact('category','products','seo'));
    }

}
