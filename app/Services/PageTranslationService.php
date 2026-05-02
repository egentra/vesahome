<?php

namespace App\Services;

use App\Models\Page;
use VildanBina\LaravelAutoTranslation\Services\TranslationEngineService;

class PageTranslationService
{
    public function __construct(
        protected TranslationEngineService $engine
    ) {}

    public function translate(Page $page, ?string $sourceLocale = null, bool $overwrite = false): void
    {
        $locales = $this->getSupportedLocales();
        $driver = $this->resolveDriver((string) config('auto-translations.default_driver', 'openai'));

        $sourceLocale = $this->resolveSourceLocale($page, $sourceLocale, $locales);

        $translatableFields = [
            'hero_title',
            'hero_breadcrumb',
            'story_title',
            'story_body',
            'why_title',
            'why_text',
            'trusted_title',
            'trusted_text',
        ];

        foreach ($translatableFields as $field) {
            $this->translateJsonField($page, $field, $locales, $sourceLocale, $driver, $overwrite);
        }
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

    private function translateJsonField(Page $page, string $field, array $locales, string $sourceLocale, string $driver, bool $overwrite): void
    {
        $translations = (array) ($page->{$field} ?? []);
        $baseText = $translations[$sourceLocale] ?? null;

        if (!$baseText) {
            return;
        }

        foreach ($locales as $locale) {
            if ($locale === $sourceLocale) {
                continue;
            }

            if (!$overwrite && !empty($translations[$locale])) {
                continue;
            }

            $translations[$locale] = $this->translateText((string) $baseText, $sourceLocale, $locale, $driver);
        }

        $page->update([$field => $translations]);
    }

    private function translateText(string $text, string $sourceLocale, string $targetLocale, string $driver): string
    {
        try {
            $res = $this->engine->translate(
                ['text' => $text],
                $sourceLocale,
                $targetLocale,
                $driver
            );

            return $res['text'] ?? ($res[0]['text'] ?? $text);
        } catch (\Throwable $e) {
            return $text;
        }
    }

    private function resolveSourceLocale(Page $page, ?string $requested, array $locales): string
    {
        $fallback = config('locales.fallback', config('app.fallback_locale', 'en'));

        if ($requested && in_array($requested, $locales, true)) {
            return $requested;
        }

        $preferredAdmin = config('locales.admin_input_locale', null);
        if ($preferredAdmin && in_array($preferredAdmin, $locales, true)) {
            return $preferredAdmin;
        }

        // If admin filled some locale already, use the first non-empty we can find.
        $fieldsToProbe = ['hero_title', 'story_title', 'why_title', 'trusted_title'];
        foreach ($fieldsToProbe as $field) {
            $translations = (array) ($page->{$field} ?? []);
            foreach ($locales as $loc) {
                if (!empty($translations[$loc])) {
                    return $loc;
                }
            }
        }

        return in_array($fallback, $locales, true) ? $fallback : ($locales[0] ?? 'en');
    }

    private function resolveDriver(string $preferred): string
    {
        // If preferred driver is misconfigured, fall back to a working one.
        if ($preferred === 'google' && !env('GOOGLE_API_KEY')) {
            return env('OPENAI_API_KEY') ? 'openai' : $preferred;
        }

        if ($preferred === 'openai' && !env('OPENAI_API_KEY')) {
            return env('GOOGLE_API_KEY') ? 'google' : $preferred;
        }

        return $preferred;
    }
}

