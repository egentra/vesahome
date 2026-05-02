<?php

namespace App\Services;

use App\Models\Frontend\HaliModelleri\HaliModel;
use Illuminate\Support\Str;
use VildanBina\LaravelAutoTranslation\Services\TranslationEngineService;

class CategoryTranslationService
{
    protected string $baseLocale = 'tr';

    public function __construct(
        protected TranslationEngineService $engine
    ) {}

    public function translate(HaliModel $category): void
    {
        $locales = config('locales.supported', []);
        $driver  = config('auto-translations.default_driver', 'google');

        $this->translateFields($category, $locales, $driver);
    }

    private function translateFields(HaliModel $category, array $locales, string $driver): void
    {

        $nameTranslations        = (array) ($category->name ?? []);
        $slugTranslations        = (array) ($category->slug ?? []);
        $descriptionTranslations = (array) ($category->description ?? []);
        $seoTitleTranslations    = (array) ($category->seo_title ?? []);
        $seoDescTranslations     = (array) ($category->seo_description ?? []);
        $seoKeywordsTranslations = (array) ($category->seo_keywords ?? []);

        $baseName        = $nameTranslations[$this->baseLocale] ?? null;
        $baseDescription = $descriptionTranslations[$this->baseLocale] ?? null;
        $baseSeoTitle    = $seoTitleTranslations[$this->baseLocale] ?? null;
        $baseSeoDesc     = $seoDescTranslations[$this->baseLocale] ?? null;
        $baseSeoKeywords = $seoKeywordsTranslations[$this->baseLocale] ?? null;

        if (!$baseName) return;

        foreach ($locales as $locale) {

            if ($locale === $this->baseLocale) continue;

            // NAME
            if (empty($nameTranslations[$locale])) {

                $translatedName = $this->translateText($baseName, $locale, $driver);

                $nameTranslations[$locale] = $translatedName;

                if ($translatedName) {

                    $baseSlug = Str::slug($translatedName);
                    $slug = $baseSlug;
                    $counter = 1;

                    while (
                        HaliModel::where("slug->{$locale}", $slug)
                            ->where('id','!=',$category->id)
                            ->exists()
                    ) {
                        $slug = $baseSlug.'-'.$counter++;
                    }

                    $slugTranslations[$locale] = $slug;
                }
            }

            // DESCRIPTION
            if ($baseDescription && empty($descriptionTranslations[$locale])) {
                $descriptionTranslations[$locale] =
                    $this->translateText($baseDescription,$locale,$driver);
            }

            // SEO TITLE
            if ($baseSeoTitle && empty($seoTitleTranslations[$locale])) {
                $seoTitleTranslations[$locale] =
                    $this->translateText($baseSeoTitle,$locale,$driver);
            }

            // SEO DESC
            if ($baseSeoDesc && empty($seoDescTranslations[$locale])) {
                $seoDescTranslations[$locale] =
                    $this->translateText($baseSeoDesc,$locale,$driver);
            }

            // SEO KEYWORDS
            if ($baseSeoKeywords && empty($seoKeywordsTranslations[$locale])) {
                $seoKeywordsTranslations[$locale] =
                    $this->translateText($baseSeoKeywords,$locale,$driver);
            }
        }

        $category->update([
            'name'            => $nameTranslations,
            'slug'            => $slugTranslations,
            'description'     => $descriptionTranslations,
            'seo_title'       => $seoTitleTranslations,
            'seo_description' => $seoDescTranslations,
            'seo_keywords'    => $seoKeywordsTranslations,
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
