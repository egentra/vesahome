<?php

namespace App\Jobs;

use App\Models\Frontend\Products\Product;
use App\Models\ProductAiSeo;
use App\Services\AiProductService;
use App\Services\ProductAiSeoTranslationService;
use App\Models\Frontend\HaliModelleri\HaliModel;
use App\Models\Frontend\Brands\Brand;
use App\DTO\ProductSeoData;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class GenerateProductSeoJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    public $productId;
    public $validated;
    public $imagePaths;

    public function __construct($productId, $validated, $imagePaths)
    {
        $this->productId = $productId;
        $this->validated = $validated;
        $this->imagePaths = $imagePaths;
    }

    public function handle(AiProductService $aiService)
    {
        try {

            $product = Product::find($this->productId);

            if (!$product) {
                Log::error('PRODUCT NOT FOUND IN AI JOB', [
                    'product_id' => $this->productId
                ]);
                return;
            }

            $locale = config('app.locale', 'tr');

            /*
            |--------------------------------------------------------------------------
            | CATEGORY & BRAND
            |--------------------------------------------------------------------------
            */

            $category = null;
            $brand = null;

            if (!empty($this->validated['category_id'])) {
                $category = HaliModel::find($this->validated['category_id']);
            }

            if (!empty($this->validated['brand_id'])) {
                $brand = Brand::find($this->validated['brand_id']);
            }

            $categoryName = $category?->name['tr'] ?? '';
            $brandName = $brand?->name ?? '';

            /*
            |--------------------------------------------------------------------------
            | AI SEO GENERATION
            |--------------------------------------------------------------------------
            */

            try {

                $aiData = $aiService->generateSeoContent([
                    'name' => $this->validated['name'],
                    'category' => $categoryName,
                    'brand' => $brandName,
                    'description' => $this->validated['description'] ?? '',
                    'tags' => $this->validated['tags'] ?? []
                ]);

            } catch (\Throwable $e) {

                Log::warning('AI FAILED, USING FALLBACK SEO', [
                    'product_id' => $product->id,
                    'error' => $e->getMessage()
                ]);

                $aiData = new ProductSeoData([
                    'seo_title' => $this->validated['name'] ?? '',
                    'seo_description' => $this->validated['description'] ?? '',
                    'short_description' => $this->validated['description'] ?? '',
                    'long_description' => $this->validated['description'] ?? '',
                    'product_story' => '',
                    'product_features' => [],
                    'seo_keywords' => [],
                    'semantic_keywords' => [],
                    'faq' => [],
                    'image_alt_tags' => [],
                    'schema_json' => []
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | SCHEMA BASE
            |--------------------------------------------------------------------------
            */

            $schema = $aiData->schema_json ?? [];

            if (!is_array($schema)) {
                $schema = [];
            }

            /*
            |--------------------------------------------------------------------------
            | IMAGE NORMALIZATION
            |--------------------------------------------------------------------------
            */

            $images = [];

            if (!empty($this->imagePaths) && is_array($this->imagePaths)) {

                foreach ($this->imagePaths as $path) {

                    if (!$path) {
                        continue;
                    }

                    if (!str_starts_with($path, 'storage/')) {
                        $path = 'storage/' . ltrim($path, '/');
                    }

                    $images[] = asset($path);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | REMOVE AI PLACEHOLDER IMAGE
            |--------------------------------------------------------------------------
            */

            if (isset($schema['image']) && is_string($schema['image'])) {

                if (
                    str_contains($schema['image'], 'image_url') ||
                    str_contains($schema['image'], 'URL_TO_PRODUCT_IMAGE') ||
                    str_contains($schema['image'], 'placeholder')
                ) {
                    unset($schema['image']);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | SET SCHEMA IMAGES
            |--------------------------------------------------------------------------
            */

            if (!empty($images)) {
                $schema['image'] = $images;
            }

            /*
            |--------------------------------------------------------------------------
            | PRODUCT URL
            |--------------------------------------------------------------------------
            */

            $productUrl = route('product.show', [
                'locale' => $locale,
                'segment' => config('locales.route_segments.product')[$locale] ?? 'product',
                'product' => $product->slug[$locale] ?? $product->slug['tr']
            ]);

            /*
            |--------------------------------------------------------------------------
            | PRICE DETECTION
            |--------------------------------------------------------------------------
            */

            $price =
                $this->validated['price_try']
                ?? $this->validated['price_usd']
                ?? $this->validated['price_eur']
                ?? 0;

            $currency =
                !empty($this->validated['price_try']) ? 'TRY' :
                (!empty($this->validated['price_usd']) ? 'USD' : 'EUR');

            /*
            |--------------------------------------------------------------------------
            | OFFERS FIX
            |--------------------------------------------------------------------------
            */

            if (!isset($schema['offers']) || !is_array($schema['offers'])) {
                $schema['offers'] = [];
            }

            $schema['sku'] = $this->validated['sku'] ?? null;
            $schema['offers']['url'] = $productUrl;
            $schema['offers']['price'] = $price;
            $schema['offers']['priceCurrency'] = $currency;
            $schema['offers']['availability'] = "https://schema.org/InStock";
            $schema['offers']['itemCondition'] = "https://schema.org/NewCondition";

            /*
            |--------------------------------------------------------------------------
            | SAVE SEO DATA
            |--------------------------------------------------------------------------
            */

            $payload = [

                'product_id' => $product->id,

                'seo_title' => $aiData->seo_title,
                'seo_description' => $aiData->seo_description,

                'short_description' => $aiData->short_description,
                'long_description' => $aiData->long_description,

                'product_story' => $aiData->product_story,

                'product_features' => $aiData->product_features,
                'seo_keywords' => $aiData->seo_keywords,
                'semantic_keywords' => $aiData->semantic_keywords,

                'faq' => $aiData->faq,
                'image_alt_tags' => $aiData->image_alt_tags,

                'schema_json' => $schema
            ];

            $seo = ProductAiSeo::create($payload);

            /*
            |--------------------------------------------------------------------------
            | TRANSLATE SEO
            |--------------------------------------------------------------------------
            */

            app(ProductAiSeoTranslationService::class)
                ->translate($seo);

            Log::info('AI SEO GENERATED SUCCESSFULLY', [
                'product_id' => $product->id
            ]);

        } catch (\Throwable $e) {

            Log::error('AI JOB FAILED', [
                'product_id' => $this->productId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

        }
    }
}
