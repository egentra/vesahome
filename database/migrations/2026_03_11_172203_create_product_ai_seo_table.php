<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_ai_seo', function (Blueprint $table) {

            $table->id();

            // ürün bağlantısı
            $table->unsignedBigInteger('product_id')->index();

            // SEO alanları
            $table->string('seo_title', 120)->nullable();
            $table->string('seo_description', 255)->nullable();

            // içerikler
            $table->text('short_description')->nullable();
            $table->longText('long_description')->nullable();
            $table->longText('product_story')->nullable();

            // JSON alanlar
            $table->json('product_features')->nullable();
            $table->json('seo_keywords')->nullable();
            $table->json('semantic_keywords')->nullable();
            $table->json('faq')->nullable();
            $table->json('image_alt_tags')->nullable();

            // schema
            $table->json('schema_json')->nullable();

            $table->timestamps();

            // foreign key
            $table->foreign('product_id')
                ->references('id')
                ->on('products')
                ->cascadeOnDelete();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_ai_seo');
    }
};
