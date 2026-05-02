<?php

namespace App\Services;

use VildanBina\LaravelAutoTranslation\Services\TranslationEngineService;

class BannerTranslationService
{
    protected string $baseLocale = 'tr';

    public function __construct(
        protected TranslationEngineService $engine
    ) {}

    /**
     * Yalnızca Türkçe metin alanlarından tüm desteklenen diller için JSON alanlarını üretir.
     * URL alanları (buton / ürün linki) tüm dillere aynı değerle kopyalanır.
     *
     * @param  array<string, string|null>  $textFields  title, description, button_text, product_name, discount_label
     * @param  array<string, string|null>  $urlFields  button_link, product_link
     * @return array{title: array, description: array, button_text: array, button_link: array, product_name: array, product_link: array, discount_label: array}
     */
    public function buildLocalizedArrays(array $textFields, array $urlFields): array
    {
        $supported = config('locales.supported', ['tr', 'en']);
        if (! is_array($supported)) {
            $supported = ['tr', 'en'];
        }

        $driver = config('auto-translations.default_driver', 'google');

        $baseTitle = isset($textFields['title']) ? trim((string) $textFields['title']) : '';
        $baseDesc = isset($textFields['description']) ? trim((string) $textFields['description']) : '';
        $baseBtn = isset($textFields['button_text']) ? trim((string) $textFields['button_text']) : '';
        $baseProduct = isset($textFields['product_name']) ? trim((string) $textFields['product_name']) : '';
        $baseDiscount = isset($textFields['discount_label']) ? trim((string) $textFields['discount_label']) : '';

        $singleButtonLink = $urlFields['button_link'] ?? null;
        $singleProductLink = $urlFields['product_link'] ?? null;

        $title = [];
        $description = [];
        $button_text = [];
        $product_name = [];
        $discount_label = [];
        $button_link = [];
        $product_link = [];

        foreach ($supported as $locale) {
            $button_link[$locale] = $singleButtonLink !== null && $singleButtonLink !== '' ? (string) $singleButtonLink : null;
            $product_link[$locale] = $singleProductLink !== null && $singleProductLink !== '' ? (string) $singleProductLink : null;
        }

        foreach ($supported as $locale) {
            if ($locale === $this->baseLocale) {
                $title[$locale] = $baseTitle !== '' ? $baseTitle : null;
                $description[$locale] = $baseDesc !== '' ? $baseDesc : null;
                $button_text[$locale] = $baseBtn !== '' ? $baseBtn : null;
                $product_name[$locale] = $baseProduct !== '' ? $baseProduct : null;
                $discount_label[$locale] = $baseDiscount !== '' ? $baseDiscount : null;

                continue;
            }

            $title[$locale] = $baseTitle !== '' ? $this->translateText($baseTitle, $locale, $driver) : null;
            $description[$locale] = $baseDesc !== '' ? $this->translateText($baseDesc, $locale, $driver) : null;
            $button_text[$locale] = $baseBtn !== '' ? $this->translateText($baseBtn, $locale, $driver) : null;
            $product_name[$locale] = $baseProduct !== '' ? $this->translateText($baseProduct, $locale, $driver) : null;
            $discount_label[$locale] = $baseDiscount !== '' ? $this->translateText($baseDiscount, $locale, $driver) : null;
        }

        return [
            'title' => $title,
            'description' => $description,
            'button_text' => $button_text,
            'button_link' => $button_link,
            'product_name' => $product_name,
            'product_link' => $product_link,
            'discount_label' => $discount_label,
        ];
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
        } catch (\Throwable) {
            return $text;
        }
    }
}
