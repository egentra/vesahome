<?php

$cloudNameFromUrl = '';
$cloudinaryUrl = (string) env('CLOUDINARY_URL', '');
if ($cloudinaryUrl !== '') {
    $parsedHost = parse_url($cloudinaryUrl, PHP_URL_HOST);
    if (is_string($parsedHost) && $parsedHost !== '') {
        $cloudNameFromUrl = $parsedHost;
    }
}

return [
    /*
    |--------------------------------------------------------------------------
    | AR Feature Toggle
    |--------------------------------------------------------------------------
    */
    'enabled' => (bool) env('AR_ENABLED', false),

    /*
    |--------------------------------------------------------------------------
    | Generation mode
    |--------------------------------------------------------------------------
    | manual: only discover existing files (local/cloudinary), do not generate
    | local_blender: generate .glb on the same server using Blender
    | remote_api: send product image to a remote AR generation API
    */
    'generator_mode' => env('AR_GENERATOR_MODE', 'manual'),
    'auto_generate_on_product_save' => (bool) env('AR_AUTO_GENERATE_ON_SAVE', false),

    /*
    |--------------------------------------------------------------------------
    | Auto discover local AR files by slug
    |--------------------------------------------------------------------------
    | true => checks:
    | - public/ar-models/{product-slug}.glb + .usdz
    | - public/ar-models/{product-slug}/model.glb + model.usdz
    */
    'auto_discover_local' => true,

    /*
    |--------------------------------------------------------------------------
    | Auto generation settings
    |--------------------------------------------------------------------------
    */
    'blender' => [
        // Windows example: C:\\Program Files\\Blender Foundation\\Blender 4.0\\blender.exe
        'binary' => env('AR_BLENDER_BIN', 'blender'),
        'script' => env('AR_BLENDER_SCRIPT', 'scripts/generate_carpet_glb.py'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Remote AR generation API
    |--------------------------------------------------------------------------
    | Expected response example:
    | {
    |   "status": "success",
    |   "glb_url": "https://.../model.glb",
    |   "usdz_url": "https://.../model.usdz"
    | }
    */
    'remote_api' => [
        'endpoint' => env('AR_REMOTE_API_ENDPOINT', ''),
        'api_key' => env('AR_REMOTE_API_KEY', ''),
        'timeout' => (int) env('AR_REMOTE_API_TIMEOUT', 90),
        'verify_ssl' => (bool) env('AR_REMOTE_API_VERIFY_SSL', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Cloudinary discovery (shared hosting friendly)
    |--------------------------------------------------------------------------
    */
    'cloudinary' => [
        'enabled' => (bool) env('AR_CLOUDINARY_ENABLED', true),
        'cloud_name' => env('CLOUDINARY_CLOUD_NAME', $cloudNameFromUrl),
        'folder' => env('AR_CLOUDINARY_FOLDER', 'ar-models'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Product AR Model Mapping
    |--------------------------------------------------------------------------
    | Key can be product slug (recommended) or product id.
    | Provide at least one of glb/usdz.
    */
    'models' => [
        // Example:
        // 'koza-sahara-bordure-b3610hh-krem-bordure-vizon-turuncu' => [
        //     'glb' => 'https://your-cdn.com/ar/koza-sahara.glb',
        //     'usdz' => 'https://your-cdn.com/ar/koza-sahara.usdz',
        //     'placement' => 'floor',
        //     'scale' => 'auto',
        // ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Optional Fallback Model
    |--------------------------------------------------------------------------
    */
    'fallback' => [
        'glb' => '',
        'usdz' => '',
        'placement' => 'floor',
        'scale' => 'auto',
    ],
];
