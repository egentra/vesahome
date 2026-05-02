<?php

namespace App\Services;

use App\Models\ProductAiSeo;
use App\Models\ProductAiSeoTranslation;
use VildanBina\LaravelAutoTranslation\Services\TranslationEngineService;

class ProductAiSeoTranslationService
{

    protected string $baseLocale = 'tr';

    // olması gereken diller
    protected array $defaultLocales = [
        'ar',
        'de',
        'en',
        'es',
        'fr',
        'it',
        'pl',
        'ru',
        'tr'
    ];

    public function __construct(
        protected TranslationEngineService $engine
    ) {}

    public function translate(ProductAiSeo $seo): void
    {

        // config varsa onu al
        $locales = config('locales.supported');

        // config yoksa default kullan
        if (!$locales || !is_array($locales)) {
            $locales = $this->defaultLocales;
        }

        $driver = config('auto-translations.default_driver','google');

        foreach ($locales as $locale) {

            // base locale çevirilmez
            if ($locale === $this->baseLocale) {
                continue;
            }

            // daha önce çeviri varsa tekrar yapma
            if (
                ProductAiSeoTranslation::where('product_ai_seo_id',$seo->id)
                    ->where('locale',$locale)
                    ->exists()
            ) {
                continue;
            }

            $translated = $this->translateSeo($seo,$locale,$driver);

            ProductAiSeoTranslation::create([

                'product_ai_seo_id' => $seo->id,
                'locale' => $locale,

                'seo_title' => $translated['seo_title'],
                'seo_description' => $translated['seo_description'],

                'short_description' => $translated['short_description'],
                'long_description' => $translated['long_description'],
                'product_story' => $translated['product_story'],

                'product_features' => $translated['product_features'],
                'seo_keywords' => $translated['seo_keywords'],
                'semantic_keywords' => $translated['semantic_keywords'],

                'faq' => $translated['faq'],
                'image_alt_tags' => $translated['image_alt_tags'],

                'schema_json' => $translated['schema_json']

            ]);

        }

    }

    private function translateSeo(ProductAiSeo $seo,string $locale,string $driver): array
    {

        return [

            'seo_title' => $this->translateText($seo->seo_title,$locale,$driver),

            'seo_description' => $this->translateText($seo->seo_description,$locale,$driver),

            'short_description' => $this->translateText($seo->short_description,$locale,$driver),

            'long_description' => $this->translateText($seo->long_description,$locale,$driver),

            'product_story' => $this->translateText($seo->product_story,$locale,$driver),

            'product_features' => $this->translateArray($seo->product_features,$locale,$driver),

            'seo_keywords' => $this->translateArray($seo->seo_keywords,$locale,$driver),

            'semantic_keywords' => $this->translateArray($seo->semantic_keywords,$locale,$driver),

            'faq' => $this->translateFaq($seo->faq,$locale,$driver),

            'image_alt_tags' => $this->translateArray($seo->image_alt_tags,$locale,$driver),

            'schema_json' => $seo->schema_json,

        ];

    }

    private function translateArray($array,string $locale,string $driver): array
    {

        if(!is_array($array)){
            return [];
        }

        $translated=[];

        foreach($array as $key=>$value){

            if(is_string($value)){

                $translated[$key] = $this->translateText($value,$locale,$driver);

            }
            elseif(is_array($value)){

                $translated[$key] = $this->translateArray($value,$locale,$driver);

            }
            else{

                $translated[$key] = $value;

            }

        }

        return $translated;

    }

    private function translateFaq($faq,string $locale,string $driver): array
    {

        if(!is_array($faq)){
            return [];
        }

        $translated=[];

        foreach($faq as $item){

            $translated[]=[

                'question' => $this->translateText($item['question'] ?? '',$locale,$driver),

                'answer' => $this->translateText($item['answer'] ?? '',$locale,$driver)

            ];

        }

        return $translated;

    }

    private function translateText(string $text,string $targetLocale,string $driver): string
    {

        if(!$text){
            return $text;
        }

        try{

            $res = $this->engine->translate(
                ['text'=>$text],
                $this->baseLocale,
                $targetLocale,
                $driver
            );

            return $res['text'] ?? ($res[0]['text'] ?? $text);

        }
        catch(\Throwable $e){

            return $text;

        }

    }

}
