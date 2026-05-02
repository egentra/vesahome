<?php

namespace App\Http\Controllers\Admin\Products;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;

// Models
use App\Models\Frontend\Products\Product;
use App\Models\Frontend\Products\ProductTranslation;
use App\Models\Frontend\Products\ProductImage;
use App\Models\Frontend\Products\ProductAttributeValue;
use App\Models\Frontend\Tags\Tag;
use App\Models\Frontend\HaliModelleri\HaliModel;
use App\Models\Frontend\Brands\Brand;
use App\Models\Frontend\Products\ProductAttribute;
use App\Models\Frontend\Collections\Collection as ProdCollection;
use App\Jobs\GenerateProductArModelJob;

class ProductController extends Controller
{
    /**
     * GET /admin/products
     */
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 20);
        $q = $request->query('q', null);
        $locale = $request->query('locale', app()->getLocale());

        $query = Product::with(['translations' => function ($q) use ($locale) {
            $q->where('locale', $locale);
        }, 'brand', 'images'])->ordered();

        if ($q) {
            $query->whereHas('translations', function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%");
            })->orWhere('sku', 'like', "%{$q}%");
        }

        $products = $query->paginate($perPage)->withQueryString();

        $locales = config('locales.supported', ['tr', 'en']);

        return view('admin.products.index', compact('products', 'locales'));
    }

    /**
     * GET /admin/products/create
     */
    public function create()
    {
        // MARKALAR (salt gösterim için)
        $brandQ = Brand::query();
        if (Schema::hasColumn((new Brand())->getTable(), 'order')) {
            $brandQ->orderBy('order');
        } else {
            $brandQ->orderBy('name');
        }
        $brands = $brandQ->get(['id', 'name']);

        // category table name (dinamik)
        $categoryTable = (new HaliModel)->getTable();

        // KATEGORİ KÖKLERİ (HaliModel ağacı) - order sütunu varsa kullan
        $catQ = HaliModel::with('children')->whereNull('parent_id');
        if (Schema::hasColumn($categoryTable, 'order')) {
            $catQ->orderBy('order');
        } else {
            $catQ->orderBy('id');
        }
        $categories = $catQ->get();

        // ATTRIBUTE TANIMLARI (ProductAttribute)
        $attrQ = ProductAttribute::query();
        if (Schema::hasColumn((new ProductAttribute())->getTable(), 'sort_order')) {
            $attrQ->orderBy('sort_order');
        } else {
            $attrQ->orderBy('id');
        }
        $attributes = $attrQ->get(['id', 'name', 'type']);

        // KOLEKSİYONLAR (markasıyla birlikte)
        $colQ = ProdCollection::with('brand:id,name');
        if (Schema::hasColumn((new ProdCollection())->getTable(), 'order')) {
            $colQ->orderBy('order');
        }
        $collections = $colQ->get(['id', 'brand_id', 'name']);

        $locales = config('locales.supported', ['tr', 'en']);

        return view('admin.products.create', compact(
            'brands',
            'categories',
            'attributes',
            'locales',
            'collections'
        ));
    }

    /**
     * POST /admin/products
     */
    public function store(Request $request)
    {
        \Log::info('STEP 1 - FORM DATA', $request->all());

        $categoryTable = (new HaliModel)->getTable();

        $rules = [
            'sku' => ['nullable', 'string', 'max:255', 'unique:products,sku'],
            'price_try' => ['required', 'numeric'],
            'price_eur' => ['nullable', 'numeric'],
            'sale_price_try' => ['nullable', 'numeric'],
            'sale_price_eur' => ['nullable', 'numeric'],
            'sale_ends_at' => ['nullable', 'date'],
            'width_cm' => ['nullable', 'numeric'],
            'height_cm' => ['nullable', 'numeric'],
            'is_custom_cut' => ['sometimes', 'boolean'],
            'custom_cut_meta' => ['nullable', 'array'],
            'collection_id' => ['required', 'integer', 'exists:' . (new ProdCollection())->getTable() . ',id'],
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['integer', "exists:{$categoryTable},id"],

            'tags_tr' => ['nullable', 'array'],
            'tags_tr.*' => ['string', 'max:100'],

            'translations' => ['required', 'array'],
            'translations.*.name' => ['nullable', 'string', 'max:255'],
            'translations.*.slug' => ['nullable', 'string', 'max:255'],
            'translations.*.description' => ['nullable', 'string'],

            'attributes' => ['nullable', 'array'],
            'attributes.*.attribute_id' => ['required', 'integer'],
        ];

        $validated = $request->validate($rules);

        \Log::info('STEP 2 - VALIDATED DATA', $validated);

        DB::beginTransaction();

        try {

            $collection = ProdCollection::with('brand:id')->findOrFail($validated['collection_id']);
            $brandId = $collection->brand_id;

            \Log::info('STEP 3 - COLLECTION', [
                'collection_id' => $collection->id,
                'brand_id' => $brandId
            ]);

            $product = Product::create([
                'sku' => $validated['sku'] ?? null,
                'price_try' => $validated['price_try'],
                'price_eur' => $validated['price_eur'] ?? 0,
                'sale_price_try' => $validated['sale_price_try'] ?? null,
                'sale_price_eur' => $validated['sale_price_eur'] ?? null,
                'sale_ends_at' => $validated['sale_ends_at'] ?? null,
                'width_cm' => $validated['width_cm'] ?? null,
                'height_cm' => $validated['height_cm'] ?? null,
                'is_custom_cut' => isset($validated['is_custom_cut']) ? (bool)$validated['is_custom_cut'] : false,
                'custom_cut_meta' => $validated['custom_cut_meta'] ?? null,
                'brand_id' => $brandId,
                'collection_id' => $collection->id,
                'is_active' => true,
            ]);

            \Log::info('STEP 4 - PRODUCT CREATED', $product->toArray());

            foreach ($validated['translations'] as $locale => $t) {

                $name = $t['name'] ?? null;
                $slug = $t['slug'] ?? null;

                if (empty($slug)) {
                    $slug = $product->makeCompositeSlug($locale, $name);
                }

                ProductTranslation::updateOrCreate(
                    ['product_id' => $product->id, 'locale' => $locale],
                    [
                        'name' => $name,
                        'slug' => $slug,
                        'description' => $t['description'] ?? null,
                        'short_description' => $t['short_description'] ?? null,
                    ]
                );
            }

            \Log::info('STEP 5 - TRANSLATIONS SAVED');

            if (!empty($validated['category_ids'])) {
                $product->categories()->sync($validated['category_ids']);
                \Log::info('STEP 6 - CATEGORIES SYNCED', $validated['category_ids']);
            }

            // TAGS
            $trTags = array_values(array_filter($validated['tags_tr'] ?? []));

            \Log::info('STEP 7 - TR TAGS CLEANED', $trTags);

            $detail = ProductDetail::create([
                'product_id' => $product->id,
                'brand_id' => $brandId,
                'tags' => [
                    'tr' => $trTags
                ],
            ]);

            \Log::info('STEP 8 - PRODUCT DETAIL CREATED', [
                'detail_id' => $detail->id,
                'tags_saved' => $detail->tags
            ]);

            if (!empty($validated['attributes'])) {
                $this->syncAttributes($product, $validated['attributes']);
                \Log::info('STEP 9 - ATTRIBUTES SYNCED');
            }

            \Log::info('STEP 10 - BEFORE TRANSLATE', [
                'detail_tags' => $product->fresh()->detail->tags ?? null
            ]);

            app(\App\Services\ProductTranslationService::class)
                ->translate($product->fresh(['detail']));

            \Log::info('STEP 11 - AFTER TRANSLATE', [
                'detail_tags' => $product->fresh()->detail->tags ?? null
            ]);

            DB::commit();

            if ((bool) config('ar.auto_generate_on_product_save', false)) {
                GenerateProductArModelJob::dispatch($product->id)->afterCommit();
            }

            \Log::info('STEP 12 - TRANSACTION COMMIT');

            return redirect()
                ->route('admin.products.index')
                ->with('success', 'Ürün başarıyla oluşturuldu.');
        } catch (\Throwable $e) {

            DB::rollBack();

            \Log::error('STORE ERROR', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);

            return back()
                ->withInput()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }
    /**
     * GET /admin/products/{id}/edit
     */
    public function edit($id)
    {
        $product = Product::with(['translations', 'images', 'categories', 'tags', 'attributeValues.attribute', 'collection.brand'])->findOrFail($id);

        $brands = Brand::select('id', 'name')->orderBy('name')->get();

        $categoryTable = (new HaliModel)->getTable();
        $catQ = HaliModel::with('children')->whereNull('parent_id');
        if (Schema::hasColumn($categoryTable, 'order')) {
            $catQ->orderBy('order');
        } else {
            $catQ->orderBy('id');
        }
        $categories = $catQ->get();

        // attributes for attribute rows
        $attrQ = ProductAttribute::query();
        if (Schema::hasColumn((new ProductAttribute())->getTable(), 'sort_order')) {
            $attrQ->orderBy('sort_order');
        } else {
            $attrQ->orderBy('id');
        }
        $attributes = $attrQ->get(['id', 'name', 'type']);

        // collections for edit view
        $colQ = ProdCollection::with('brand:id,name');
        if (Schema::hasColumn((new ProdCollection())->getTable(), 'order')) {
            $colQ->orderBy('order');
        } else {
            $colQ->orderBy('name');
        }
        $collections = $colQ->get(['id', 'brand_id', 'name']);

        $locales = config('locales.supported', ['tr', 'en']);

        return view('admin.products.edit', compact('product', 'brands', 'categories', 'attributes', 'collections', 'locales'));
    }

    /**
     * PUT /admin/products/{id}
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $categoryTable = (new HaliModel)->getTable();

        $rules = [
            'sku'                => ['nullable', 'string', 'max:255', Rule::unique('products', 'sku')->ignore($product->id)],
            'price_try'          => ['required', 'numeric'],
            'price_eur'          => ['nullable', 'numeric'],
            'sale_price_try'     => ['nullable', 'numeric'],
            'sale_price_eur'     => ['nullable', 'numeric'],
            'sale_ends_at'       => ['nullable', 'date'],
            'width_cm'           => ['nullable', 'numeric'],
            'height_cm'          => ['nullable', 'numeric'],
            'is_custom_cut'      => ['sometimes', 'boolean'],
            'custom_cut_meta'    => ['nullable', 'array'],
            'collection_id'      => ['required', 'integer', 'exists:' . (new ProdCollection())->getTable() . ',id'],
            'category_ids'       => ['nullable', 'array'],
            'category_ids.*'     => ['integer', "exists:{$categoryTable},id"],
            'tag_names'          => ['nullable', 'array'],
            'translations'       => ['required', 'array'],
            'translations.*.name' => ['nullable', 'string', 'max:255'],
            'attributes'         => ['nullable', 'array'],
            'attributes.*.attribute_id' => ['required', 'integer'],
        ];

        $validated = $request->validate($rules);

        DB::beginTransaction();
        try {
            $collection = ProdCollection::with('brand:id')->findOrFail($validated['collection_id']);
            $brandId = $collection->brand_id;

            $product->update([
                'sku'             => $validated['sku'] ?? $product->sku,
                'price_try'       => $validated['price_try'],
                'price_eur'       => $validated['price_eur'] ?? $product->price_eur,
                'sale_price_try'  => $validated['sale_price_try'] ?? $product->sale_price_try,
                'sale_price_eur'  => $validated['sale_price_eur'] ?? $product->sale_price_eur,
                'sale_ends_at'    => $validated['sale_ends_at'] ?? $product->sale_ends_at,
                'width_cm'        => $validated['width_cm'] ?? $product->width_cm,
                'height_cm'       => $validated['height_cm'] ?? $product->height_cm,
                'is_custom_cut'   => isset($validated['is_custom_cut']) ? (bool)$validated['is_custom_cut'] : $product->is_custom_cut,
                'custom_cut_meta' => $validated['custom_cut_meta'] ?? $product->custom_cut_meta,
                'collection_id'   => $collection->id,
                'brand_id'        => $brandId,
            ]);

            // translations
            foreach ($validated['translations'] as $locale => $t) {
                $name = $t['name'] ?? null;
                $slug = $t['slug'] ?? null;
                if (empty($slug)) {
                    $slug = $product->makeCompositeSlug($locale, $name);
                }

                ProductTranslation::updateOrCreate(
                    ['product_id' => $product->id, 'locale' => $locale],
                    [
                        'name' => $name,
                        'slug' => $slug,
                        'description' => $t['description'] ?? null,
                        'short_description' => $t['short_description'] ?? null,
                    ]
                );
            }

            // categories
            if (isset($validated['category_ids'])) {
                $product->categories()->sync($validated['category_ids']);
            }

            // tags
            if (!empty($validated['tag_names'])) {
                $this->syncTags($product, $validated['tag_names']);
            }

            // attributes
            if (!empty($validated['attributes'])) {
                $this->syncAttributes($product, $validated['attributes']);
            }

            // images
            if ($request->hasFile('images')) {
                $this->uploadImages($product, $request->file('images'));
            }

            DB::commit();

            if ((bool) config('ar.auto_generate_on_product_save', false)) {
                GenerateProductArModelJob::dispatch($product->id)->afterCommit();
            }

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['status' => 'ok', 'message' => 'Güncellendi', 'data' => ['id' => $product->id]]);
            }
            return redirect()->route('admin.products.index')->with('success', 'Ürün başarıyla güncellendi.');
        } catch (\Throwable $e) {
            DB::rollBack();
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
            }
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * DELETE /admin/products/{id}
     */
    public function destroy(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        DB::beginTransaction();
        try {
            $product->delete();
            DB::commit();

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['status' => 'ok', 'message' => 'Silindi']);
            }

            return redirect()->route('admin.products.index')->with('success', 'Ürün silindi.');
        } catch (\Throwable $e) {
            DB::rollBack();
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
            }
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Upload images and attach to product
     */
    protected function uploadImages(Product $product, $files)
    {
        $disk = Storage::disk('public');
        $saved = [];

        // current max order
        $currentMax = (int) ($product->images()->max('order') ?? 0);

        foreach ((array)$files as $file) {
            if (!$file || !$file->isValid()) continue;

            $ext = $file->getClientOriginalExtension() ?: 'jpg';
            $basename = Str::random(40);
            $filename = "products/{$basename}.{$ext}";

            $disk->putFileAs('products', $file, "{$basename}.{$ext}");

            $img = ProductImage::create([
                'product_id' => $product->id,
                'path' => $filename,
                'mime_type' => $file->getClientMimeType(),
                'alt' => null,
                'is_main' => $product->images()->count() ? false : true,
                'order' => ++$currentMax,
            ]);

            $saved[] = $img;
        }

        return $saved;
    }

    /**
     * Sync tags by names
     */
    protected function syncTags(Product $product, array $tagNames)
    {
        $tagIds = [];
        foreach ($tagNames as $name) {
            $name = trim($name);
            if ($name === '') continue;
            $slug = Str::slug($name);
            $tag = Tag::firstOrCreate(['slug' => $slug], ['name' => $name]);
            $tagIds[] = $tag->id;
        }
        if (count($tagIds)) $product->tags()->sync($tagIds);
    }

    /**
     * Sync attribute values (simple replacement for provided attributes)
     */
    protected function syncAttributes(Product $product, array $attributes)
    {
        $attributeIds = array_filter(array_map(fn($a) => $a['attribute_id'] ?? null, $attributes));
        if (count($attributeIds)) {
            ProductAttributeValue::where('product_id', $product->id)
                ->whereIn('attribute_id', $attributeIds)
                ->delete();
        }

        foreach ($attributes as $a) {
            if (empty($a['attribute_id'])) continue;
            ProductAttributeValue::create([
                'product_id' => $product->id,
                'attribute_id' => $a['attribute_id'],
                'value_text' => $a['value_text'] ?? null,
                'value_number' => $a['value_number'] ?? null,
                'value_boolean' => isset($a['value_boolean']) ? (bool)$a['value_boolean'] : null,
                'value_json' => $a['value_json'] ?? null,
                'label' => $a['label'] ?? null,
            ]);
        }
    }
}
