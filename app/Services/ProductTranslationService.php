<?php

namespace App\Services;

use App\Models\Frontend\Products\Product;
use Illuminate\Support\Str;
use VildanBina\LaravelAutoTranslation\Services\TranslationEngineService;

class ProductTranslationService
{
    protected string $baseLocale = 'tr';

    public function __construct(
        protected TranslationEngineService $engine
    ) {}

    public function translate(Product $product): void
    {
        $supportedLocales = $this->getSupportedLocales();
        $driver = config('auto-translations.default_driver', 'google');

        $this->translateProductFields($product, $supportedLocales, $driver);
        $this->translateTags($product, $supportedLocales, $driver);
    }

    private function getSupportedLocales(): array
    {
        $locales = config('locales.supported', []);

        if (!is_array($locales)) {
            return [];
        }

        return array_is_list($locales)
            ? $locales
            : array_keys($locales);
    }

    private function translateProductFields(Product $product, array $locales, string $driver): void
    {
        $nameTranslations        = (array) ($product->name ?? []);
        $slugTranslations        = (array) ($product->slug ?? []);
        $descriptionTranslations = (array) ($product->description ?? []);

        $baseName        = $nameTranslations[$this->baseLocale] ?? null;
        $baseDescription = $descriptionTranslations[$this->baseLocale] ?? null;

        if (!$baseName) {
            return;
        }

        foreach ($locales as $locale) {

            if ($locale === $this->baseLocale) continue;
            if (!empty($nameTranslations[$locale])) continue;

            // NAME
            $translatedName = $this->translateText($baseName, $locale, $driver);

            // DESCRIPTION
            $translatedDescription = $baseDescription
                ? $this->translateText($baseDescription, $locale, $driver)
                : null;

            $nameTranslations[$locale] = $translatedName;
            $descriptionTranslations[$locale] = $translatedDescription;

            // SLUG
            if ($translatedName) {

                $baseSlug = Str::slug($translatedName);
                $slug = $baseSlug;
                $counter = 1;

                while (
                    Product::where("slug->{$locale}", $slug)
                        ->where('id', '!=', $product->id)
                        ->exists()
                ) {
                    $slug = $baseSlug . '-' . $counter++;
                }

                $slugTranslations[$locale] = $slug;
            }
        }

        $product->update([
            'name'        => $nameTranslations,
            'slug'        => $slugTranslations,
            'description' => $descriptionTranslations,
        ]);
    }

    private function translateTags(Product $product, array $locales, string $driver): void
    {
        $detail = $product->detail;

        if (!$detail || empty($detail->tags)) {
            return;
        }

        $tagTranslations = (array) $detail->tags;

        // Eğer eski format ["a","b"] ise → {"tr": ["a","b"]}
        if (array_is_list($tagTranslations)) {
            $tagTranslations = [
                $this->baseLocale => $tagTranslations
            ];
        }

        $baseTags = $tagTranslations[$this->baseLocale] ?? [];

        if (empty($baseTags)) {
            return;
        }

        foreach ($locales as $locale) {

            if ($locale === $this->baseLocale) continue;
            if (!empty($tagTranslations[$locale])) continue;

            $tagTranslations[$locale] = [];

            foreach ($baseTags as $tag) {
                $translatedTag = $this->translateText($tag, $locale, $driver);
                $tagTranslations[$locale][] = $translatedTag;
            }
        }

        $detail->update([
            'tags' => $tagTranslations
        ]);
    }

    private function translateText(string $text, string $targetLocale, string $driver): string
    {
        try {
            $res = $this->engine->translate(
                ['text' => $text],
                $this->baseLocale,
                $targetLocale,
                $driver
            );

            return $res['text'] ?? ($res[0]['text'] ?? $text);

        } catch (\Throwable $e) {
            return $text;
        }
    }
}
