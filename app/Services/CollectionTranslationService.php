<?php

namespace App\Services;

use App\Models\Frontend\Collections\Collection;
use Illuminate\Support\Str;
use VildanBina\LaravelAutoTranslation\Services\TranslationEngineService;

class CollectionTranslationService
{
    public function __construct(
        protected TranslationEngineService $engine
    ) {}

    public function buildLocalizedArrays(
        string $nameTr,
        ?string $descriptionTr,
        ?string $slugTr = null,
        ?int $ignoreId = null
    ): array {
        $supported = config('locales.supported', ['tr', 'en']);
        if (!is_array($supported)) {
            $supported = ['tr', 'en'];
        }

        $baseLocale = config('locales.admin_input_locale', 'tr');
        $nameTr = trim($nameTr);
        $descriptionTr = $descriptionTr !== null ? trim($descriptionTr) : null;
        $slugTr = $slugTr !== null ? trim($slugTr) : null;

        $name = [];
        $description = [];
        $slug = [];

        // Special names: do NOT translate name/slug; copy TR to all locales.
        $baseSlug = Str::slug($slugTr !== null && $slugTr !== '' ? $slugTr : $nameTr) ?: 'collection';

        foreach ($supported as $locale) {
            $name[$locale] = $nameTr;
            $slug[$locale] = Collection::ensureUniqueSlugForLocale($locale, $baseSlug, $ignoreId);

            // Only translate description (optional)
            if ($locale === $baseLocale) {
                $description[$locale] = $descriptionTr !== '' ? $descriptionTr : null;
            } else {
                $description[$locale] = ($descriptionTr !== null && $descriptionTr !== '')
                    ? $this->translateText($descriptionTr, $locale)
                    : null;
            }
        }

        return [
            'name' => $name,
            'description' => $description,
            'slug' => $slug,
        ];
    }

    private function translateText(string $text, string $targetLocale): string
    {
        $driver = config('auto-translations.default_driver', 'google');
        try {
            $res = $this->engine->translate(
                ['text' => $text],
                config('locales.admin_input_locale', 'tr'),
                $targetLocale,
                $driver
            );

            return $res['text'] ?? ($res[0]['text'] ?? $text);
        } catch (\Throwable) {
            return $text;
        }
    }
}

