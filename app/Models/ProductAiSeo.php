<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductAiSeo extends Model
{
    protected $table = 'product_ai_seo';

    protected $fillable = [
        'product_id',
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

    public function translations()
    {
        return $this->hasMany(ProductAiSeoTranslation::class,'product_ai_seo_id');
    }
}
