<?php

namespace App\Services;

use App\Helpers\AiJsonHelper;
use Illuminate\Support\Facades\Log;

class AiProductService
{
    protected $client;

    public function __construct()
    {
        $this->client = \OpenAI::factory()
            ->withApiKey(config('services.openai.key'))
            ->make();
    }

    /**
     * Array / object gelen değerleri stringe çevirir
     */
    private function normalizeInput($value): string
    {
        if (is_array($value)) {
            return implode(', ', $value);
        }

        if (is_object($value)) {
            return json_encode($value, JSON_UNESCAPED_UNICODE);
        }

        return (string) $value;
    }

    /**
     * AI çıktısını DB yapısına normalize eder
     */
    private function normalizeOutput(array $data): array
    {
        $arrayFields = [
            'product_features',
            'seo_keywords',
            'semantic_keywords',
            'faq',
            'image_alt_tags'
        ];

        foreach ($arrayFields as $field) {

            if (!isset($data[$field])) {
                $data[$field] = [];
                continue;
            }

            if (is_string($data[$field])) {
                $data[$field] = array_map('trim', explode(',', $data[$field]));
            }

            if (is_object($data[$field])) {
                $data[$field] = (array) $data[$field];
            }

            if (!is_array($data[$field])) {
                $data[$field] = [];
            }
        }

        if (isset($data['schema_json']) && is_string($data['schema_json'])) {

            $decoded = json_decode($data['schema_json'], true);

            if (json_last_error() === JSON_ERROR_NONE) {
                $data['schema_json'] = $decoded;
            } else {
                $data['schema_json'] = [];
            }
        }

        return $data;
    }

    /**
     * AI response temizleme
     */
    private function sanitizeResponse(string $content): string
    {
        $content = trim($content);

        // markdown json block temizle
        $content = preg_replace('/```json|```/', '', $content);

        // control characters temizle
        $content = preg_replace('/[\x00-\x1F\x7F]/u', '', $content);

        // UTF8 normalize
        $content = mb_convert_encoding($content, 'UTF-8', 'UTF-8');

        return trim($content);
    }

    public function generateSeoContent(array $productData)
    {

        $name = $this->normalizeInput($productData['name'] ?? '');
        $category = $this->normalizeInput($productData['category'] ?? '');
        $brand = $this->normalizeInput($productData['brand'] ?? '');
        $description = $this->normalizeInput($productData['description'] ?? '');
        $tags = $this->normalizeInput($productData['tags'] ?? '');

        $prompt = "
You are an expert SEO strategist and e-commerce content specialist.

Generate a complete SEO package for a product page optimized for Google Search, rich snippets, and e-commerce conversions.

Product Information:

Product Name: {$name}
Category: {$category}
Brand: {$brand}
Description: {$description}
Tags: {$tags}

OUTPUT LANGUAGE: Turkish

Return STRICT JSON only.

Rules:
- Do NOT include comments
- Do NOT include explanations
- Only valid JSON
- No markdown blocks

Required structure:

{
\"seo_title\": \"\",
\"seo_description\": \"\",
\"short_description\": \"\",
\"long_description\": \"\",
\"product_features\": [],
\"seo_keywords\": [],
\"semantic_keywords\": [],
\"faq\": [],
\"image_alt_tags\": [],
\"product_story\": \"\",
\"schema_json\": {}
}
";

        Log::info('AI PROMPT', ['prompt' => $prompt]);

        try {

            $response = $this->client->chat()->create([
                'model' => 'gpt-4o-mini',
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'temperature' => 0.6,
                'max_tokens' => 2000
            ]);

        } catch (\Throwable $e) {

            Log::error('AI REQUEST FAILED', [
                'error' => $e->getMessage()
            ]);

            throw $e;
        }

        $content = $response->choices[0]->message->content ?? '';

        Log::info('AI RAW RESPONSE', [
            'content' => $content
        ]);

        // RESPONSE CLEAN
        $content = $this->sanitizeResponse($content);

        Log::info('JSON ERROR', [
            'error' => json_last_error_msg(),
            'content' => $content
        ]);

        // JSON EXTRACT
        $data = AiJsonHelper::extractJson($content);

        if (!$data) {

            Log::error('AI JSON PARSE FAILED', [
                'raw_response' => $content
            ]);

            throw new \Exception('AI JSON parse edilemedi');
        }

        if (!AiJsonHelper::validateSeoStructure($data)) {

            Log::error('AI JSON STRUCTURE INVALID', [
                'data' => $data
            ]);

            throw new \Exception('AI JSON eksik alan içeriyor');
        }

        $data = $this->normalizeOutput($data);

        Log::info('AI NORMALIZED DATA', [
            'data' => $data
        ]);

        return new \App\DTO\ProductSeoData($data);
    }
}
