<?php

namespace App\Helpers;

class AiJsonHelper
{
    /**
     * AI response içinden JSON'u temizler
     */
    public static function extractJson(string $text): ?array
    {
        if (!$text) {
            return null;
        }

        $text = trim($text);

        // 1️⃣ önce direkt decode dene
        $decoded = json_decode($text, true);

        if (json_last_error() === JSON_ERROR_NONE) {
            return $decoded;
        }

        // 2️⃣ markdown temizle
        $text = preg_replace('/```json|```/i', '', $text);

        // 3️⃣ json blok extraction
        $start = strpos($text, '{');
        $end   = strrpos($text, '}');

        if ($start === false || $end === false) {
            return null;
        }

        $json = substr($text, $start, $end - $start + 1);

        // trailing comma fix
        $json = preg_replace('/,\s*}/', '}', $json);
        $json = preg_replace('/,\s*]/', ']', $json);

        return json_decode($json, true);
    }

    /**
     * JSON decode + fallback fix
     */
    public static function decodeJson(string $json): ?array
    {
        if (!$json) {
            return null;
        }

        $data = json_decode($json, true);

        if (json_last_error() === JSON_ERROR_NONE) {
            return $data;
        }

        /*
        |--------------------------------------------------------------------------
        | FALLBACK FIX ATTEMPT
        |--------------------------------------------------------------------------
        */

        // newline temizle
        $json = str_replace(["\n", "\r", "\t"], '', $json);

        // tekrar trailing comma fix
        $json = preg_replace('/,\s*}/', '}', $json);
        $json = preg_replace('/,\s*]/', ']', $json);

        $data = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return null;
        }

        return $data;
    }

    /**
     * AI çıktısında zorunlu alanları kontrol eder
     */
    public static function validateSeoStructure(array $data): bool
    {
        $required = [
            'seo_title',
            'seo_description',
            'short_description',
            'long_description',
            'product_features',
            'seo_keywords',
            'semantic_keywords',
            'faq',
            'image_alt_tags',
            'product_story',
            'schema_json'
        ];

        foreach ($required as $field) {

            if (!array_key_exists($field, $data)) {
                return false;
            }

        }

        return true;
    }
}
