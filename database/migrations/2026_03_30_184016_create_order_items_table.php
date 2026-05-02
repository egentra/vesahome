<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            // 🔗 ORDER
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();

            // 🔗 PRODUCT STRUCTURE
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_detail_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_size_id')->nullable()->constrained()->nullOnDelete();

            /*
            |--------------------------------------------------------------------------
            | SNAPSHOT (CRITICAL)
            |--------------------------------------------------------------------------
            */

            // Çok dilli olduğu için JSON
            $table->json('product_name');

            // slug da array olduğu için JSON
            $table->json('product_slug')->nullable();

            // Görsel (string yeterli)
            $table->string('product_image')->nullable();

            // SKU (detail'dan geliyor)
            $table->string('sku')->nullable();

            /*
            |--------------------------------------------------------------------------
            | VARIANT / SIZE
            |--------------------------------------------------------------------------
            */

            $table->string('size_label')->nullable(); // "120x180" gibi
            $table->boolean('is_custom_size')->default(false);

            $table->decimal('custom_width_cm', 8, 2)->nullable();
            $table->decimal('custom_length_cm', 8, 2)->nullable();

            $table->decimal('calculated_square_meter', 10, 4)->nullable();

            /*
            |--------------------------------------------------------------------------
            | 💰 FİYAT SNAPSHOT (EN KRİTİK KISIM)
            |--------------------------------------------------------------------------
            */

            // 3 para birimini ayrı ayrı tutuyoruz (senin sisteme uygun)
            $table->decimal('unit_price_try', 10, 2)->nullable();
            $table->decimal('unit_price_usd', 10, 2)->nullable();
            $table->decimal('unit_price_eur', 10, 2)->nullable();

            $table->decimal('total_price_try', 10, 2)->nullable();
            $table->decimal('total_price_usd', 10, 2)->nullable();
            $table->decimal('total_price_eur', 10, 2)->nullable();

            // aktif sipariş para birimi
            $table->string('currency', 3);

            /*
            |--------------------------------------------------------------------------
            | ADET
            |--------------------------------------------------------------------------
            */

            $table->integer('quantity')->default(1);

            /*
            |--------------------------------------------------------------------------
            | EXTRA (ileride lazım olacak)
            |--------------------------------------------------------------------------
            */

            $table->json('meta')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
