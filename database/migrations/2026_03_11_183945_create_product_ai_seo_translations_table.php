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
        Schema::create('product_ai_seo_translations', function (Blueprint $table) {

            $table->id();

            // AI SEO ana kaydı
            $table->unsignedBigInteger('product_ai_seo_id')->index();

            // dil
            $table->string('locale',5)->index();

            // SEO alanları
            $table->string('seo_title',255)->nullable();
            $table->text('seo_description')->nullable();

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

            // ilişki
            $table->foreign('product_ai_seo_id')
                ->references('id')
                ->on('product_ai_seo')
                ->cascadeOnDelete();

            // aynı ürün aynı dil tekrar eklenmesin
            $table->unique(['product_ai_seo_id','locale']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_ai_seo_translations');
    }
};
