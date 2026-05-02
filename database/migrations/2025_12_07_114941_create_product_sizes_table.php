<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('product_sizes', function (Blueprint $table) {
            $table->id();

            // Hangi ürüne ait
            $table->unsignedBigInteger('product_id');

            // Gösterilecek ebat etiketi (ör: "80 x Rulo")
            $table->string('label')->nullable();

            // Genişlik cm olarak (ör: 80)
            $table->integer('width_cm')->nullable();

            // Rulo türü (şimdilik "rulo" sabit)
            $table->string('type')->default('rulo');

            // Kullanıcının gireceği minimum-maksimum uzunluk sınırları
            $table->decimal('min_length', 10, 2)->default(1.00);
            $table->decimal('max_length', 10, 2)->default(30.00);
            $table->decimal('step_length', 10, 2)->default(0.10); // artış miktarı (10 cm)

            // 1 metre fiyatı
            $table->decimal('price_per_meter', 10, 2)->nullable();

            // Aktif / pasif
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            // Foreign key
            $table->foreign('product_id')
                ->references('id')->on('products')
                ->cascadeOnDelete();
        });
    }

    public function down()
    {
        Schema::dropIfExists('product_sizes');
    }
};
