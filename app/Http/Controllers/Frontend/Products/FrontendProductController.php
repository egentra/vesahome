<?php

namespace App\Http\Controllers\Frontend\Products;

use App\Http\Controllers\Controller;
use App\Models\Frontend\HaliModelleri\HaliModel;
use App\Models\Frontend\Products\ProductComment;
use App\Models\Frontend\Products\Product;
use App\Models\Frontend\Collections\Collection;
use App\Models\Frontend\Brands\Brand;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class FrontendProductController extends Controller
{
    /**
     * Tekil ürün detay sayfası
     *
     * @param string $title (slug)
     */
    public function show(string $locale, string $segment, Product $product)
    {
        // İlişkileri yükle
        $product->load(['details.brand', 'category', 'categories', 'comments', 'aiSeo']);

        $detail = $product->detail;

        $seo = $product->aiSeo;

        if ($seo) {

            $translation = $seo->translations()
                ->where('locale', $locale)
                ->first();

            if ($translation) {
                $seo = $translation;
            }
        }

        /*
    |--------------------------------------------------------------------------
    | Görseller
    |--------------------------------------------------------------------------
    */
        $images = $detail?->images ?? [];

        if (!is_array($images) || empty($images)) {
            $images = [$product->main_image];
        }

        $images = array_values(array_filter(array_map(
            fn($img) => is_array($img)
                ? ($img['src'] ?? $img['url'] ?? null)
                : $img,
            $images
        )));

        /*
    |--------------------------------------------------------------------------
    | Fiyat Bilgisi
    |--------------------------------------------------------------------------
    */
        $price             = (float) ($detail?->price ?? 0);
        $discountPrice     = $detail?->discount_price
            ? (float) $detail->discount_price
            : null;
        $discountPercent   = $detail?->discount_percent ?? null;
        $discountExpiresAt = $detail?->discount_expires_at;
        $currency          = $detail?->getActiveCurrency() ?? 'TRY';

        /*
    |--------------------------------------------------------------------------
    | Beden & Renk
    |--------------------------------------------------------------------------
    */
        $sizes = $product->details
            ->pluck('size')
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        $colors = $product->details
            ->pluck('color')
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        /*
    |--------------------------------------------------------------------------
    | Tags
    |--------------------------------------------------------------------------
    */
        $seoKeywords = is_array($seo?->seo_keywords ?? null) ? $seo->seo_keywords : [];
        $semanticKeywords = is_array($seo?->semantic_keywords ?? null) ? $seo->semantic_keywords : [];

        $tags = collect(array_merge($seoKeywords, $semanticKeywords))
            ->filter(fn($tag) => is_string($tag) && trim($tag) !== '')
            ->map(fn($tag) => trim($tag))
            ->unique()
            ->values()
            ->all();

        if (empty($tags)) {
            $tags = $detail?->tags_translated ?? [];
        }

        /*
    |--------------------------------------------------------------------------
    | Brand
    |--------------------------------------------------------------------------
    */
        $brand = $detail?->brand;

        /*
    |--------------------------------------------------------------------------
    | Kategori
    |--------------------------------------------------------------------------
    */
        $categoryName = $product->category_names ?: 'Uncategorized';

        /*
    |--------------------------------------------------------------------------
    | Related Products
    |--------------------------------------------------------------------------
    */
        $categoryIds = $product->categories->pluck('id')->all();
        if (empty($categoryIds) && $product->category_id) {
            $categoryIds = [(int) $product->category_id];
        }

        $relatedProducts = Product::where('id', '!=', $product->id)
            ->where('is_active', true)
            ->when(!empty($categoryIds), function ($query) use ($categoryIds) {
                $query->where(function ($q) use ($categoryIds) {
                    $q->whereIn('category_id', $categoryIds)
                        ->orWhereHas('categories', function ($sq) use ($categoryIds) {
                            $sq->whereIn('categories.id', $categoryIds);
                        });
                });
            })
            ->take(4)
            ->get();

        if ($relatedProducts->count() < 4 && $detail?->brand_id) {

            $needed = 4 - $relatedProducts->count();

            $brandProducts = Product::where('id', '!=', $product->id)
                ->where('is_active', true)
                ->whereHas(
                    'details',
                    fn($q) =>
                    $q->where('brand_id', $detail->brand_id)
                )
                ->take($needed)
                ->get();

            $relatedProducts = $relatedProducts->merge($brandProducts);
        }

        if ($relatedProducts->count() < 4) {

            $needed = 4 - $relatedProducts->count();

            $fallbackProducts = Product::where('id', '!=', $product->id)
                ->where('is_active', true)
                ->inRandomOrder()
                ->take($needed)
                ->get();

            $relatedProducts = $relatedProducts->merge($fallbackProducts);
        }

        /*
    |--------------------------------------------------------------------------
    | Rulo Ölçüleri
    |--------------------------------------------------------------------------
    */
        $productSizes = $product->sizes()
            ->where('is_active', true)
            ->orderBy('width_cm', 'asc')
            ->get()
            ->map(fn($size) => [
                'id'        => $size->id,
                'label'     => $size->label,
                'width_cm'  => $size->width_cm,
                'height_cm' => $size->height_cm,
            ]);

        $productDetailIds = $product->details->pluck('id');

        $approvedComments = ProductComment::query()
            ->with('user')
            ->whereIn('product_detail_id', $productDetailIds)
            ->approved()
            ->latest()
            ->get();

        $canReview = false;
        if (auth()->check()) {
            $canReview = OrderItem::query()
                ->where('product_id', $product->id)
                ->whereHas('order', function ($q) {
                    $q->where('user_id', auth()->id())
                        ->where('payment_status', 'paid');
                })
                ->exists();
        }

        $ar = $this->resolveArModelForProduct($product, $locale);

        return view('frontend.products.product-details', compact(
            'product',
            'images',
            'price',
            'discountPrice',
            'discountPercent',
            'discountExpiresAt',
            'currency',
            'sizes',
            'colors',
            'tags',
            'categoryName',
            'relatedProducts',
            'brand',
            'productSizes',
            'seo',
            'ar',
            'approvedComments',
            'canReview',
        ));
    }

    public function storeComment(Request $request, string $locale, Product $product)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:10|max:3000',
        ]);

        $user = auth()->user();
        if (!$user) {
            return back()->withErrors(['review' => 'Yorum yapmak için giriş yapmalısınız.']);
        }

        $hasPurchased = OrderItem::query()
            ->where('product_id', $product->id)
            ->whereHas('order', function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->where('payment_status', 'paid');
            })
            ->exists();

        if (!$hasPurchased) {
            return back()->withErrors(['review' => 'Bu ürünü satın almadan yorum yapamazsınız.']);
        }

        $detailId = (int) ($product->detail?->id ?? $product->details()->value('id'));
        if ($detailId <= 0) {
            return back()->withErrors(['review' => 'Ürün detayı bulunamadı.']);
        }

        ProductComment::updateOrCreate(
            [
                'product_detail_id' => $detailId,
                'user_id' => $user->id,
            ],
            [
                'rating' => (int) $request->integer('rating'),
                'comment' => trim((string) $request->string('comment')),
                'approved' => false,
            ]
        );

        return back()->with('success', 'Yorumunuz alındı, onay sonrası yayınlanacaktır.');
    }

    public function arView(string $locale, Product $product)
    {
        $ar = $this->resolveArModelForProduct($product, $locale);

        if (!$ar['enabled']) {
            return redirect()->route('product.show', [
                'locale' => $locale,
                'segment' => config('locales.route_segments.product.' . $locale),
                'product' => $product->slug_translated,
            ])->with('error', __('ar.not_available'));
        }

        return view('frontend.products.ar-view', compact('product', 'ar'));
    }

    public function tag(string $locale, string $slug)
    {
        $targetSlug = Str::slug($slug);

        $allProducts = Product::query()
            ->with([
                'details.brand',
                'aiSeo.translations' => fn($q) => $q->where('locale', $locale),
            ])
            ->where('is_active', true)
            ->latest()
            ->get();

        $filtered = $allProducts->filter(function (Product $product) use ($locale, $targetSlug) {
            $seo = $product->aiSeo;
            if (!$seo) {
                return false;
            }

            $translation = $seo->translations->first();
            $seoKeywords = is_array($translation?->seo_keywords ?? null)
                ? $translation->seo_keywords
                : (is_array($seo->seo_keywords ?? null) ? $seo->seo_keywords : []);
            $semanticKeywords = is_array($translation?->semantic_keywords ?? null)
                ? $translation->semantic_keywords
                : (is_array($seo->semantic_keywords ?? null) ? $seo->semantic_keywords : []);

            $allTags = collect(array_merge($seoKeywords, $semanticKeywords))
                ->filter(fn($tag) => is_string($tag) && trim($tag) !== '')
                ->map(fn($tag) => Str::slug($tag))
                ->unique()
                ->values()
                ->all();

            return in_array($targetSlug, $allTags, true);
        })->values();

        $perPage = 12;
        $currentPage = max(1, (int) request('page', 1));
        $items = $filtered->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $products = new LengthAwarePaginator(
            $items,
            $filtered->count(),
            $perPage,
            $currentPage,
            [
                'path' => request()->url(),
                'query' => request()->query(),
            ]
        );

        $tagTitle = str_replace('-', ' ', $slug);

        return view('frontend.products.tag', compact('products', 'tagTitle', 'slug'));
    }

    private function resolveArModelForProduct(Product $product, string $locale): array
    {
        if (!(bool) config('ar.enabled', false)) {
            return [
                'enabled' => false,
                'glb' => '',
                'usdz' => '',
                'scale' => 'auto',
                'placement' => 'floor',
                'title' => (string) $product->name_translated,
                'ar_view_url' => '',
                'qr_url' => '',
            ];
        }

        $models = (array) config('ar.models', []);
        $fallback = (array) config('ar.fallback', []);
        $autoLocal = (bool) config('ar.auto_discover_local', true);
        $detail = $product->detail()->first();

        $slug = (string) $product->slug_translated;
        $id = (string) $product->id;
        $model = [];

        $detailGlb = trim((string) ($detail?->ar_glb_url ?? ''));
        $detailUsdz = trim((string) ($detail?->ar_usdz_url ?? ''));
        if ($detailGlb !== '' || $detailUsdz !== '') {
            $model = [
                'glb' => $detailGlb,
                'usdz' => $detailUsdz,
            ];
        }

        if (empty($model) && $slug !== '' && isset($models[$slug]) && is_array($models[$slug])) {
            $model = $models[$slug];
        } elseif (empty($model) && isset($models[$id]) && is_array($models[$id])) {
            $model = $models[$id];
        } elseif (empty($model)) {
            $model = $fallback;
        }

        // If config mapping is not provided, auto-discover local files by slug.
        if ($autoLocal && empty($model['glb']) && empty($model['usdz'])) {
            $localModel = $this->discoverLocalArAssets($product, $slug);
            if (!empty($localModel['glb']) || !empty($localModel['usdz'])) {
                $model = array_merge($model, $localModel);
            }
        }

        if (empty($model['glb']) && empty($model['usdz'])) {
            $cloudModel = $this->discoverCloudinaryArAssets($product, $slug);
            if (!empty($cloudModel['glb']) || !empty($cloudModel['usdz'])) {
                $model = array_merge($model, $cloudModel);
            }
        }

        $glb = trim((string) ($model['glb'] ?? ''));
        $usdz = trim((string) ($model['usdz'] ?? ''));
        $enabled = $glb !== '' || $usdz !== '';

        $arViewUrl = URL::route('product.ar.view', [
            'locale' => $locale,
            'product' => $product->slug_translated,
        ]);

        return [
            'enabled' => $enabled,
            'glb' => $glb,
            'usdz' => $usdz,
            'scale' => (string) ($model['scale'] ?? 'auto'),
            'placement' => (string) ($model['placement'] ?? 'floor'),
            'title' => (string) ($model['title'] ?? $product->name_translated),
            'ar_view_url' => $arViewUrl,
            'qr_url' => 'https://api.qrserver.com/v1/create-qr-code/?size=280x280&data=' . urlencode($arViewUrl),
        ];
    }

    private function discoverLocalArAssets(Product $product, string $currentLocaleSlug): array
    {
        $safeSlug = Str::slug($currentLocaleSlug);
        $idBase = 'product-' . $product->id;
        $candidates = [
            [
                'glb_path' => public_path("ar-models/{$idBase}.glb"),
                'glb_url' => asset("ar-models/{$idBase}.glb"),
                'usdz_path' => public_path("ar-models/{$idBase}.usdz"),
                'usdz_url' => asset("ar-models/{$idBase}.usdz"),
            ],
        ];

        if ($safeSlug !== '') {
            $candidates = array_merge($candidates, [
            [
                'glb_path' => public_path("ar-models/{$safeSlug}.glb"),
                'glb_url' => asset("ar-models/{$safeSlug}.glb"),
                'usdz_path' => public_path("ar-models/{$safeSlug}.usdz"),
                'usdz_url' => asset("ar-models/{$safeSlug}.usdz"),
            ],
            [
                'glb_path' => public_path("ar-models/{$safeSlug}/model.glb"),
                'glb_url' => asset("ar-models/{$safeSlug}/model.glb"),
                'usdz_path' => public_path("ar-models/{$safeSlug}/model.usdz"),
                'usdz_url' => asset("ar-models/{$safeSlug}/model.usdz"),
            ],
            ]);
        }

        foreach ($candidates as $candidate) {
            $glb = file_exists($candidate['glb_path']) ? $candidate['glb_url'] : '';
            $usdz = file_exists($candidate['usdz_path']) ? $candidate['usdz_url'] : '';

            if ($glb !== '' || $usdz !== '') {
                return ['glb' => $glb, 'usdz' => $usdz];
            }
        }

        return ['glb' => '', 'usdz' => ''];
    }

    private function discoverCloudinaryArAssets(Product $product, string $currentLocaleSlug): array
    {
        $enabled = (bool) config('ar.cloudinary.enabled', false);
        $cloudName = trim((string) config('ar.cloudinary.cloud_name', ''));
        $folder = trim((string) config('ar.cloudinary.folder', 'ar-models'), '/');

        if (!$enabled || $cloudName === '') {
            return ['glb' => '', 'usdz' => ''];
        }

        $idBase = 'product-' . $product->id;
        $safeSlug = Str::slug($currentLocaleSlug);

        $bases = [$idBase];
        if ($safeSlug !== '') {
            $bases[] = $safeSlug;
        }

        foreach ($bases as $base) {
            $glbUrl = "https://res.cloudinary.com/{$cloudName}/raw/upload/{$folder}/{$base}.glb";
            $usdzUrl = "https://res.cloudinary.com/{$cloudName}/raw/upload/{$folder}/{$base}.usdz";

            $glbOk = $this->isRemoteFileAvailable($glbUrl);
            $usdzOk = $this->isRemoteFileAvailable($usdzUrl);

            if ($glbOk || $usdzOk) {
                return [
                    'glb' => $glbOk ? $glbUrl : '',
                    'usdz' => $usdzOk ? $usdzUrl : '',
                ];
            }
        }

        return ['glb' => '', 'usdz' => ''];
    }

    private function isRemoteFileAvailable(string $url): bool
    {
        try {
            $res = Http::timeout(2)->head($url);
            return $res->successful();
        } catch (\Throwable) {
            return false;
        }
    }



    /**
     * Shop v1 sayfası (kategori, marka, fiyat filtreli)
     */
    public function shopV1(Request $request)
    {
        $locale = app()->getLocale();

        $query = Product::query()
            ->with([
                'category',
                'categories',
                'brand',
                'details' => fn($q) => $q->with('brand')
            ])
            ->where('is_active', true)
            ->select('products.*')

            // ⭐ En kritik satır — details kaydı olmayan ürün KESİNLİKLE gelmez
            ->whereIn('products.id', function ($q) {
                $q->select('product_id')->from('product_details');
            })

            ->distinct();

        /* -------------------------
        COLLECTION FILTER (optional)
        --------------------------*/
        if ($request->filled('collection')) {
            $collection = Collection::query()
                ->where("slug->{$locale}", $request->collection)
                ->orWhere('slug->tr', $request->collection)
                ->first();

            if ($collection) {
                $query->where('collection_id', $collection->id);
            }
        }


        /* -------------------------
        CATEGORY FILTER
    --------------------------*/
        if ($request->filled('category')) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('category', fn($sq) => $sq->where('slug', $request->category))
                    ->orWhereHas('categories', fn($sq) => $sq->where('slug', $request->category));
            });
        }

        /* -------------------------
        PRICE FILTER
        (GRUPLANMIŞ OR WHERE)
    --------------------------*/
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

        /* -------------------------
        BRAND FILTER
    --------------------------*/
        if ($request->filled('brand')) {
            $query->whereHas(
                'details.brand',
                fn($q) =>
                $q->where('slug', $request->brand)
            );
        }

        /* -------------------------
        PAGINATION
    --------------------------*/
        $products = $query->paginate(12)->withQueryString();


        /* -------------------------
        FILTER MENUS
    --------------------------*/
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



        return view('shop-v1', compact('products', 'categories', 'brands'));
    }
}
