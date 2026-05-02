<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();

            // Kullanıcı giriş yapmışsa
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->onDelete('cascade');

            // Guest kullanıcılar için cihaz ID
            $table->string('device_id')->nullable()->index();

            // Ürün
            $table->foreignId('product_id')
                ->constrained('products')
                ->onDelete('cascade');

            // Ürün varyantı (stok, fiyat, renk, beden burada)
            $table->foreignId('product_detail_id')
                ->nullable()
                ->constrained('product_details')
                ->onDelete('set null');

            // Özel ebat profil ID (product_sizes tablosu)
            $table->foreignId('product_size_id')
                ->nullable()
                ->constrained('product_sizes')
                ->onDelete('set null');

            // Normal varyantlar (renk / beden)
            $table->string('size')->nullable();
            $table->string('color')->nullable();

            // Özel kesim alanları
            $table->boolean('is_custom_size')->default(false);

            // Kullanıcıdan gelen custom ölçüler
            $table->integer('custom_width_cm')->nullable();
            $table->integer('custom_length_cm')->nullable();

            // Sistem tarafından hesaplanan değerler
            $table->decimal('calculated_square_meter', 10, 4)->nullable();
            $table->decimal('unit_price', 10, 2)->nullable(); // m² fiyatı veya normal ürün fiyatı
            $table->decimal('total_price', 12, 2)->nullable();

            // Adet
            $table->integer('quantity')->default(1);

            // Ek veriler için JSON esnek alan
            $table->json('extra')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('carts');
    }
};
