<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('banner_sliders', function (Blueprint $table) {

            $table->id();

            // üst alan
            $table->string('year')->nullable();
            $table->string('season_image')->nullable();

            // içerik (multi language)
            $table->json('title');
            $table->json('description')->nullable();

            // buton
            $table->json('button_text')->nullable();
            $table->json('button_link')->nullable();

            // sağ banner görseli
            $table->string('banner_image');

            // ürün info
            $table->json('product_name')->nullable();

            // fiyat (TRY EUR USD)
            $table->json('price')->nullable();

            // indirim
            $table->integer('discount_percent')->nullable();

            // renk
            $table->string('theme_color')->nullable();

            // sıralama
            $table->integer('sort_order')->default(0);

            // aktiflik
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banner_sliders');
    }
};
