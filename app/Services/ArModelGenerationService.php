<?php

namespace App\Services;

use App\Models\Frontend\Products\Product;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class ArModelGenerationService
{
    public function generateForProduct(Product $product): array
    {
        $detail = $product->detail()->first();
        if (!$detail) {
            throw new RuntimeException('Product detail not found.');
        }

        $imagePath = $this->resolveLocalImagePath($detail->getMainImage());
        if ($imagePath === null) {
            throw new RuntimeException('Source product image not found on disk.');
        }

        [$widthM, $heightM] = $this->resolvePhysicalSizeMeters($product);
        $mode = (string) config('ar.generator_mode', 'manual');

        if ($mode === 'remote_api') {
            $generated = $this->runRemoteApiGenerator($product, $imagePath, $widthM, $heightM);
            $detail->update([
                'ar_glb_url' => $generated['glb'] ?: null,
                'ar_usdz_url' => $generated['usdz'] ?: null,
            ]);
            return $generated;
        }

        $targetDir = public_path('ar-models');
        if (!File::exists($targetDir)) {
            File::makeDirectory($targetDir, 0755, true);
        }

        $idBasedBase = 'product-' . $product->id;
        $idBasedGlb = $targetDir . DIRECTORY_SEPARATOR . $idBasedBase . '.glb';

        $this->runBlenderGenerator($imagePath, $idBasedGlb, $widthM, $heightM);

        $createdFiles = [
            'glb' => File::exists($idBasedGlb) ? asset('ar-models/' . $idBasedBase . '.glb') : '',
            'usdz' => '',
        ];

        // Create locale slug aliases so old slug-based lookups continue to work.
        $slugMap = (array) ($product->slug ?? []);
        foreach ($slugMap as $slug) {
            $safeSlug = Str::slug((string) $slug);
            if ($safeSlug === '') {
                continue;
            }
            $aliasPath = $targetDir . DIRECTORY_SEPARATOR . $safeSlug . '.glb';
            @copy($idBasedGlb, $aliasPath);
        }

        $detail->update([
            'ar_glb_url' => $createdFiles['glb'] ?: null,
            'ar_usdz_url' => $createdFiles['usdz'] ?: null,
        ]);

        return $createdFiles;
    }

    private function runRemoteApiGenerator(Product $product, string $imagePath, float $widthM, float $heightM): array
    {
        $endpoint = trim((string) config('ar.remote_api.endpoint', ''));
        if ($endpoint === '') {
            throw new RuntimeException('AR remote API endpoint is not configured.');
        }

        $apiKey = trim((string) config('ar.remote_api.api_key', ''));
        $timeout = (int) config('ar.remote_api.timeout', 90);
        $verifySsl = (bool) config('ar.remote_api.verify_ssl', true);

        $client = Http::timeout(max(10, $timeout))
            ->acceptJson()
            ->withOptions(['verify' => $verifySsl]);

        if ($apiKey !== '') {
            $client = $client->withToken($apiKey);
        }

        $response = $client
            ->attach('image', file_get_contents($imagePath), basename($imagePath))
            ->post($endpoint, [
                'product_id' => $product->id,
                'width_m' => $widthM,
                'height_m' => $heightM,
                'formats' => 'glb,usdz',
            ]);

        if (!$response->successful()) {
            throw new RuntimeException('AR remote API request failed with HTTP ' . $response->status());
        }

        $data = $response->json();
        if (!is_array($data)) {
            throw new RuntimeException('AR remote API returned invalid JSON payload.');
        }

        $status = strtolower((string) ($data['status'] ?? 'success'));
        if (in_array($status, ['failed', 'error'], true)) {
            $reason = (string) ($data['message'] ?? $data['error'] ?? 'unknown');
            throw new RuntimeException('AR remote API error: ' . $reason);
        }

        $glb = trim((string) ($data['glb_url'] ?? ($data['data']['glb_url'] ?? '')));
        $usdz = trim((string) ($data['usdz_url'] ?? ($data['data']['usdz_url'] ?? '')));

        if ($glb === '' && $usdz === '') {
            throw new RuntimeException('AR remote API response did not include GLB/USDZ URL.');
        }

        Log::info('AR REMOTE API GENERATED', [
            'product_id' => $product->id,
            'glb' => $glb,
            'usdz' => $usdz,
        ]);

        return [
            'glb' => $glb,
            'usdz' => $usdz,
        ];
    }

    private function resolveLocalImagePath(?string $rawPath): ?string
    {
        if (!$rawPath) {
            return null;
        }

        $path = trim($rawPath);
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            $parsed = parse_url($path, PHP_URL_PATH);
            $path = is_string($parsed) ? $parsed : $path;
        }

        $path = ltrim($path, '/\\');
        $candidates = [
            base_path($path),
            public_path($path),
        ];

        if (str_starts_with($path, 'storage/')) {
            $withoutStoragePrefix = substr($path, strlen('storage/'));
            $candidates[] = storage_path('app/public/' . $withoutStoragePrefix);
        }

        foreach ($candidates as $candidate) {
            if ($candidate && File::exists($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    private function resolvePhysicalSizeMeters(Product $product): array
    {
        $size = $product->sizes()
            ->where('is_active', true)
            ->whereNotNull('width_cm')
            ->whereNotNull('height_cm')
            ->orderByDesc('width_cm')
            ->orderByDesc('height_cm')
            ->first();

        $widthCm = (float) ($size?->width_cm ?? 160);
        $heightCm = (float) ($size?->height_cm ?? 230);

        $widthM = max(0.2, round($widthCm / 100, 4));
        $heightM = max(0.2, round($heightCm / 100, 4));

        return [$widthM, $heightM];
    }

    private function runBlenderGenerator(string $imagePath, string $outputGlbPath, float $widthM, float $heightM): void
    {
        $blenderBin = (string) config('ar.blender.binary', 'blender');
        $scriptPath = base_path((string) config('ar.blender.script', 'scripts/generate_carpet_glb.py'));

        if (!File::exists($scriptPath)) {
            throw new RuntimeException('Blender generation script not found: ' . $scriptPath);
        }

        $cmd = '"' . $blenderBin . '" -b --python "' . $scriptPath . '" -- '
            . '"' . $imagePath . '" '
            . '"' . $outputGlbPath . '" '
            . escapeshellarg((string) $widthM) . ' '
            . escapeshellarg((string) $heightM);

        $output = [];
        $exitCode = 0;
        exec($cmd . ' 2>&1', $output, $exitCode);

        Log::info('AR BLENDER COMMAND', [
            'command' => $cmd,
            'exit_code' => $exitCode,
            'output' => $output,
        ]);

        if ($exitCode !== 0 || !File::exists($outputGlbPath)) {
            throw new RuntimeException('AR model generation failed. Blender exit code: ' . $exitCode);
        }
    }
}
