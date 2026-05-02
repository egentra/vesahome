<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\Frontend\Products\Product;
use App\Models\Frontend\Products\ProductDetail;
use App\Models\Frontend\Products\ProductSize;
use App\Models\Frontend\HaliModelleri\HaliModel;
use App\Models\Frontend\Brands\Brand;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;
use Intervention\Image\ImageManagerStatic as Image;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Vildanbina\AutoTranslation\Facades\AutoTranslation;
use App\Services\AiProductService;
use App\Models\ProductAiSeo;
use App\Models\SizePackage;
use App\Jobs\GenerateProductSeoJob;
use App\Jobs\GenerateProductArModelJob;
use App\Models\Frontend\Collections\Collection as ProdCollection;

class ProductController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LIST PRODUCTS
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $products = Product::with(['category', 'categories'])
            ->latest()
            ->paginate(20);

        return view('admin.products.index', compact('products'));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE FORM
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        return view('admin.products.create', [
            'categories' => \App\Models\Frontend\HaliModelleri\HaliModel::orderBy('name')->get(),
            'brands'     => \App\Models\Frontend\Brands\Brand::orderBy('name')->get(),
            'collections' => ProdCollection::with('brand:id,name')->ordered()->get(['id', 'brand_id', 'name']),
            'sizePackages' => SizePackage::with('items')
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | STORE PRODUCT
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        try {

            /* --------------------------------------------------
        | VALIDATION
        -------------------------------------------------- */

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'category_ids' => 'required|array|min:1',
                'category_ids.*' => 'exists:categories,id',
                'is_active' => 'nullable|boolean',

                'sku' => 'required|string|max:255|unique:product_details,sku',
                'collection_id' => 'required|integer|exists:collections,id',
                'brand_id' => 'nullable|exists:brands,id',
                'description' => 'nullable|string',

                'price_try' => 'nullable|numeric|min:0',
                'price_usd' => 'nullable|numeric|min:0',
                'price_eur' => 'nullable|numeric|min:0',

                'discount_price_try' => 'nullable|numeric|min:0',
                'discount_price_usd' => 'nullable|numeric|min:0',
                'discount_price_eur' => 'nullable|numeric|min:0',
                'discount_expires_at' => 'nullable|date',

                'stock' => 'required|integer|min:0',

                'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',

                'tags' => 'nullable|array',
                'tags.*' => 'string|max:255',

                'sizes' => 'nullable|array',
                'sizes.*.label' => 'required_with:sizes|string|max:255',
                'sizes.*.width_cm' => 'nullable|integer|min:0',
                'sizes.*.height_cm' => 'nullable|integer|min:0',
                'sizes.*.is_active' => 'nullable|boolean',
            ]);

            DB::beginTransaction();

            $baseLocale = 'tr';

            $nameArray = [
                $baseLocale => $validated['name']
            ];

            $descriptionArray = [
                $baseLocale => $validated['description'] ?? null
            ];

            /* --------------------------------------------------
        | SLUG
        -------------------------------------------------- */

            $baseSlug = Str::slug($validated['name']);
            $slug = $baseSlug;
            $counter = 1;

            while (Product::where("slug->{$baseLocale}", $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter++;
            }

            $slugArray = [
                $baseLocale => $slug
            ];

            /* --------------------------------------------------
        | PRODUCT CREATE
        -------------------------------------------------- */

            $product = Product::create([
                'name' => $nameArray,
                'slug' => $slugArray,
                'category_id' => (int) ($validated['category_ids'][0] ?? 0) ?: null,
                'collection_id' => $validated['collection_id'],
                'description' => $descriptionArray,
                'is_active' => $request->boolean('is_active'),
            ]);

            $product->categories()->sync($validated['category_ids']);

            /* --------------------------------------------------
        | IMAGE UPLOAD
        -------------------------------------------------- */

            $imagePaths = [];

            Log::info('IMAGE FILES RAW', [
                'files' => $request->file('images')
            ]);

            if ($request->hasFile('images')) {

                $manager = new ImageManager(new Driver());

                $destinationPath = storage_path('app/public/uploads/products');

                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }

                foreach ($request->file('images') as $image) {

                    if (!$image->isValid()) {

                        Log::warning('IMAGE INVALID', [
                            'name' => $image->getClientOriginalName()
                        ]);

                        continue;
                    }

                    $fileName = Str::uuid() . '.webp';

                    Log::info('PROCESSING IMAGE', [
                        'original' => $image->getClientOriginalName(),
                        'size' => $image->getSize()
                    ]);

                    $img = $manager->read($image->getRealPath());

                    if ($img->width() > 1600) {
                        $img = $img->scale(width: 1600);
                    }

                    $img->toWebp(80)
                        ->save($destinationPath . '/' . $fileName);

                    $path = 'storage/uploads/products/' . $fileName;

                    $imagePaths[] = $path;

                    Log::info('IMAGE SAVED', [
                        'path' => $path
                    ]);
                }
            }

            Log::info('FINAL IMAGE PATHS', [
                'paths' => $imagePaths
            ]);

            /* --------------------------------------------------
        | PRODUCT DETAIL
        -------------------------------------------------- */

            $detail = ProductDetail::create([
                'product_id' => $product->id,
                'category_id' => (int) ($validated['category_ids'][0] ?? 0) ?: null,
                'brand_id' => $validated['brand_id'] ?? null,
                'sku' => $validated['sku'],
                'name' => $nameArray,
                'description' => $descriptionArray,
                'price_try' => $validated['price_try'] ?? null,
                'price_usd' => $validated['price_usd'] ?? null,
                'price_eur' => $validated['price_eur'] ?? null,
                'discount_price_try' => $validated['discount_price_try'] ?? null,
                'discount_price_usd' => $validated['discount_price_usd'] ?? null,
                'discount_price_eur' => $validated['discount_price_eur'] ?? null,
                'discount_expires_at' => $validated['discount_expires_at'] ?? null,
                'images' => $imagePaths,
                'tags' => $validated['tags'] ?? [],
                'stock' => $validated['stock'],
            ]);

            Log::info('PRODUCT DETAIL CREATED', [
                'images_saved' => $detail->images
            ]);

            /* --------------------------------------------------
        | SIZES
        -------------------------------------------------- */

            if (!empty($validated['sizes'])) {

                foreach ($validated['sizes'] as $size) {

                    ProductSize::create([
                        'product_id' => $product->id,
                        'label' => $size['label'],
                        'width_cm' => $size['width_cm'] ?? null,
                        'height_cm' => $size['height_cm'] ?? null,
                        'is_active' => $size['is_active'] ?? 1,
                    ]);
                }
            }

            DB::commit();

            if ((bool) config('ar.auto_generate_on_product_save', false)) {
                GenerateProductArModelJob::dispatch($product->id)->afterCommit();
            }

            /* --------------------------------------------------
        | AI SEO JOB
        -------------------------------------------------- */
        $jobData = [
            'name' => $validated['name'] ?? null,
            'description' => $validated['description'] ?? null,
            'tags' => $validated['tags'] ?? [],

            'category_id' => $validated['category_id'] ?? null,
            'category_ids' => $validated['category_ids'] ?? [],
            'brand_id' => $validated['brand_id'] ?? null,

            'sku' => $validated['sku'] ?? null,

            'price_try' => $validated['price_try'] ?? null,
            'price_usd' => $validated['price_usd'] ?? null,
            'price_eur' => $validated['price_eur'] ?? null,
        ];

        GenerateProductSeoJob::dispatch(
            $product->id,
            $jobData,
            $imagePaths
        );

            /* --------------------------------------------------
        | PRODUCT TRANSLATION
        -------------------------------------------------- */

            app(\App\Services\ProductTranslationService::class)
                ->translate($product);

            return redirect()
                ->route('admin.products.index')
                ->with('success', 'Ürün başarıyla oluşturuldu.');
        } catch (Throwable $e) {

            DB::rollBack();

            Log::error('PRODUCT STORE FAILED', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->withInput()->withErrors([
                'error' => $e->getMessage()
            ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT FORM
    |--------------------------------------------------------------------------
    */
    public function edit(Product $product)
    {
        $product->load(['detail', 'sizes', 'categories']);

        $categories = HaliModel::where('is_active', 1)->get();
        $brands     = Brand::where('is_active', 1)->get();

        return view('admin.products.edit', compact('product', 'categories', 'brands'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PRODUCT
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, Product $product)
    {
        $detail = $product->detail()->first();

        $skuRule = $detail
            ? 'required|string|max:255|unique:product_details,sku,' . $detail->id
            : 'required|string|max:255|unique:product_details,sku';

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_ids' => 'required|array|min:1',
            'category_ids.*' => 'exists:categories,id',
            'is_active' => 'nullable|boolean',

            'sku' => $skuRule,
            'collection_id' => 'required|integer|exists:collections,id',
            'brand_id' => 'nullable|exists:brands,id',
            'description' => 'nullable|string',

            'price_try' => 'nullable|numeric|min:0',
            'price_usd' => 'nullable|numeric|min:0',
            'price_eur' => 'nullable|numeric|min:0',

            'discount_price_try' => 'nullable|numeric|min:0',
            'discount_price_usd' => 'nullable|numeric|min:0',
            'discount_price_eur' => 'nullable|numeric|min:0',
            'discount_expires_at' => 'nullable|date',

            'stock' => 'required|integer|min:0',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:255',
        ]);

        DB::beginTransaction();

        try {
            $nameTranslations = is_array($product->name) ? $product->name : [];
            $nameTranslations['tr'] = $validated['name'];

            $descriptionTranslations = is_array($product->description) ? $product->description : [];
            $descriptionTranslations['tr'] = $validated['description'] ?? null;

            $slugTranslations = is_array($product->slug) ? $product->slug : [];
            $baseSlug = Str::slug($validated['name']);
            $slug = $baseSlug;
            $counter = 1;
            while (
                Product::where('id', '!=', $product->id)
                    ->where('slug->tr', $slug)
                    ->exists()
            ) {
                $slug = $baseSlug . '-' . $counter++;
            }
            $slugTranslations['tr'] = $slug;

            $product->update([
                'name'        => $nameTranslations,
                'slug'        => $slugTranslations,
                'category_id' => (int) ($validated['category_ids'][0] ?? 0) ?: null,
                'collection_id' => $validated['collection_id'],
                'description' => $descriptionTranslations,
                'is_active'   => $request->boolean('is_active'),
            ]);

            $product->categories()->sync($validated['category_ids']);

            $detailPayload = [
                'category_id' => (int) ($validated['category_ids'][0] ?? 0) ?: null,
                'brand_id' => $validated['brand_id'] ?? null,
                'sku' => $validated['sku'],
                'name' => $nameTranslations,
                'description' => $descriptionTranslations,
                'price_try' => $validated['price_try'] ?? null,
                'price_usd' => $validated['price_usd'] ?? null,
                'price_eur' => $validated['price_eur'] ?? null,
                'discount_price_try' => $validated['discount_price_try'] ?? null,
                'discount_price_usd' => $validated['discount_price_usd'] ?? null,
                'discount_price_eur' => $validated['discount_price_eur'] ?? null,
                'discount_expires_at' => $validated['discount_expires_at'] ?? null,
                'tags' => $validated['tags'] ?? [],
                'stock' => $validated['stock'],
            ];

            if ($detail) {
                $detail->update($detailPayload);
            } else {
                $detailPayload['product_id'] = $product->id;
                ProductDetail::create($detailPayload);
            }

            // Güncelleme sonrası tüm diller için eksik çevirileri tekrar tamamla.
            app(\App\Services\ProductTranslationService::class)
                ->translate($product->fresh(['detail']));

            DB::commit();

            // Store akışıyla uyumlu olarak SEO üretim job'ını güncellemede de tetikle.
            $freshProduct = $product->fresh(['detail']);
            $detailImages = [];
            if (is_array($freshProduct?->detail?->images)) {
                $detailImages = $freshProduct->detail->images;
            }

            $jobData = [
                'name' => $validated['name'] ?? null,
                'description' => $validated['description'] ?? null,
                'tags' => $validated['tags'] ?? [],
                'category_ids' => $validated['category_ids'] ?? [],
                'brand_id' => $validated['brand_id'] ?? null,
                'sku' => $validated['sku'] ?? null,
                'price_try' => $validated['price_try'] ?? null,
                'price_usd' => $validated['price_usd'] ?? null,
                'price_eur' => $validated['price_eur'] ?? null,
            ];

            GenerateProductSeoJob::dispatch(
                $product->id,
                $jobData,
                $detailImages
            );

            return redirect()
                ->route('admin.products.edit', $product->id)
                ->with('success', 'Ürün başarıyla güncellendi.');
        } catch (\Exception $e) {

            DB::rollBack();
            Log::error('PRODUCT UPDATE FAILED', [
                'product_id' => $product->id,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE PRODUCT (Soft Delete)
    |--------------------------------------------------------------------------
    */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Ürün başarıyla silindi.');
    }



    public function translate(Product $product)
    {
        $supportedLocales = config('locales.supported');
        $baseLocale = 'tr';

        $nameTranslations = $product->getRawOriginal('name');
        $slugTranslations = $product->getRawOriginal('slug');
        $descriptionTranslations = $product->getRawOriginal('description');

        // JSON string ise decode et
        if (is_string($nameTranslations)) {
            $nameTranslations = json_decode($nameTranslations, true) ?? [];
        }

        if (is_string($slugTranslations)) {
            $slugTranslations = json_decode($slugTranslations, true) ?? [];
        }

        if (is_string($descriptionTranslations)) {
            $descriptionTranslations = json_decode($descriptionTranslations, true) ?? [];
        }

        $baseName = $nameTranslations[$baseLocale] ?? null;
        $baseDescription = $descriptionTranslations[$baseLocale] ?? null;

        if (!$baseName) {
            return back()->with('error', 'TR isim bulunamadı.');
        }

        foreach ($supportedLocales as $locale) {

            if ($locale === $baseLocale) {
                continue;
            }

            // Eğer zaten çeviri varsa atla (overwrite yapma)
            if (!empty($nameTranslations[$locale])) {
                continue;
            }

            $translatedName = AutoTranslation::translate($baseName, $baseLocale, $locale);

            $translatedDescription = $baseDescription
                ? AutoTranslation::translate($baseDescription, $baseLocale, $locale)
                : null;

            $nameTranslations[$locale] = $translatedName;
            $slugTranslations[$locale] = Str::slug($translatedName);
            $descriptionTranslations[$locale] = $translatedDescription;
        }

        $product->update([
            'name'        => $nameTranslations,
            'slug'        => $slugTranslations,
            'description' => $descriptionTranslations,
        ]);

        return back()->with('success', 'Çeviriler oluşturuldu.');
    }
}
