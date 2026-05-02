<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductAiSeoTranslation extends Model
{
    protected $table = 'product_ai_seo_translations';

    protected $fillable = [

        'product_ai_seo_id',
        'locale',

        'seo_title',
        'seo_description',

        'short_description',
        'long_description',
        'product_story',

        'product_features',
        'seo_keywords',
        'semantic_keywords',

        'faq',
        'image_alt_tags',

        'schema_json'

    ];

    protected $casts = [

        'product_features' => 'array',
        'seo_keywords' => 'array',
        'semantic_keywords' => 'array',

        'faq' => 'array',
        'image_alt_tags' => 'array',

        'schema_json' => 'array'

    ];

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    public function aiSeo()
    {
        return $this->belongsTo(ProductAiSeo::class,'product_ai_seo_id');
    }
}
