<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();

            // Giris yapan kullanici
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->onDelete('cascade');

            // Guest kullanicilar icin
            $table->string('device_id')->nullable()->index();
            $table->string('wishlist_key')->nullable()->index();

            // Durum (active, moved_to_cart, removed)
            $table->string('status')->default('active')->index();

            // Urun baglantilari
            $table->foreignId('product_id')
                ->constrained('products')
                ->onDelete('cascade');

            $table->foreignId('product_detail_id')
                ->nullable()
                ->constrained('product_details')
                ->onDelete('set null');

            $table->foreignId('product_size_id')
                ->nullable()
                ->constrained('product_sizes')
                ->onDelete('set null');

            // Opsiyonel alanlar
            $table->text('notes')->nullable();
            $table->json('extra')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['wishlist_key', 'status']);
            $table->index(['product_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};

