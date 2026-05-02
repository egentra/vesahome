<?php

namespace App\Jobs;

use App\Models\Frontend\Products\Product;
use App\Services\ArModelGenerationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class GenerateProductArModelJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;

    public function __construct(public int $productId)
    {
    }

    public function handle(ArModelGenerationService $service): void
    {
        $mode = (string) config('ar.generator_mode', 'manual');
        if (!in_array($mode, ['local_blender', 'remote_api'], true)) {
            return;
        }

        $product = Product::find($this->productId);
        if (!$product) {
            return;
        }

        if ($mode === 'remote_api' && trim((string) config('ar.remote_api.endpoint', '')) === '') {
            $this->updateArState($product, [
                'ar_generation_status' => 'failed',
                'ar_last_error' => 'AR remote API endpoint is empty. Set AR_REMOTE_API_ENDPOINT in .env.',
            ]);
            return;
        }

        $this->updateArState($product, [
            'ar_generation_status' => 'processing',
            'ar_last_error' => null,
        ]);

        try {
            $service->generateForProduct($product);

            $this->updateArState($product, [
                'ar_generation_status' => 'success',
                'ar_last_error' => null,
                'ar_generated_at' => now(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('AR MODEL GENERATION FAILED', [
                'product_id' => $product->id,
                'message' => $e->getMessage(),
            ]);

            $this->updateArState($product, [
                'ar_generation_status' => 'failed',
                'ar_last_error' => $e->getMessage(),
            ]);
        }
    }

    private function updateArState(Product $product, array $attributes): void
    {
        $hasStatus = Schema::hasColumn('products', 'ar_generation_status');
        $hasError = Schema::hasColumn('products', 'ar_last_error');
        $hasGeneratedAt = Schema::hasColumn('products', 'ar_generated_at');

        $safe = [];
        foreach ($attributes as $key => $value) {
            if ($key === 'ar_generation_status' && !$hasStatus) {
                continue;
            }
            if ($key === 'ar_last_error' && !$hasError) {
                continue;
            }
            if ($key === 'ar_generated_at' && !$hasGeneratedAt) {
                continue;
            }
            $safe[$key] = $value;
        }

        if (!empty($safe)) {
            $product->update($safe);
        }
    }
}
