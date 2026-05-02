<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('product_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null');

            $table->string('sku')->unique();
            $table->string('name');
            $table->longText('description')->nullable();

            // Çoklu para birimi fiyatları
            $table->decimal('price_try', 10, 2)->nullable();
            $table->decimal('price_usd', 10, 2)->nullable();
            $table->decimal('price_eur', 10, 2)->nullable();

            // İndirimli fiyatlar
            $table->decimal('discount_price_try', 10, 2)->nullable();
            $table->decimal('discount_price_usd', 10, 2)->nullable();
            $table->decimal('discount_price_eur', 10, 2)->nullable();
            $table->timestamp('discount_expires_at')->nullable();

            // Görsel, etiket, ölçü
            $table->json('images')->nullable();      // Çoklu görseller
            $table->json('tags')->nullable();        // Etiketler
            $table->string('size')->nullable();      // Ölçü (ör. 160x230)

            // Stok ve puanlama
            $table->integer('stock')->default(0);
            $table->decimal('rating_avg', 3, 2)->default(0);
            $table->integer('rating_count')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_details');
    }
};
