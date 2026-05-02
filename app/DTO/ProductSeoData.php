<?php

namespace App\DTO;

class ProductSeoData
{
    public string $seo_title;
    public string $seo_description;
    public string $short_description;
    public string $long_description;

    public array $product_features;
    public array $seo_keywords;
    public array $semantic_keywords;
    public array $faq;
    public array $image_alt_tags;

    public string $product_story;
    public array $schema_json;

    public function __construct(array $data)
    {
        $this->seo_title = $data['seo_title'] ?? '';
        $this->seo_description = $data['seo_description'] ?? '';
        $this->short_description = $data['short_description'] ?? '';
        $this->long_description = $data['long_description'] ?? '';

        $this->product_features = $data['product_features'] ?? [];
        $this->seo_keywords = $data['seo_keywords'] ?? [];
        $this->semantic_keywords = $data['semantic_keywords'] ?? [];
        $this->faq = $data['faq'] ?? [];
        $this->image_alt_tags = $data['image_alt_tags'] ?? [];

        $this->product_story = $data['product_story'] ?? '';
        $this->schema_json = $data['schema_json'] ?? [];
    }
}
