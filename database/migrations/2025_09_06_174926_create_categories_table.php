<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * - name: JSON alanı, çok dilli başlıkları (ör. {"tr":"Odaya göre","en":"By Room", "ru":"По комнате"})
     * - slug: URL/SEO için benzersiz anahtar
     * - parent_id: hiyerarşi (ana kategori -> alt kategori)
     * - type: kategori grubunu belirtmek için (ör. "usage","pattern","material","feature","size")
     */
    public function up()
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();

            // Hiyerarşi
            $table->unsignedBigInteger('parent_id')->nullable()->index();

            // Çok dilli başlık (JSON), örn: {"tr":"Yolluk","en":"Runner"}
            $table->json('name')->nullable();

            // Kısa opsiyonel açıklama (çok dilli)
            $table->json('description')->nullable();

            // Slug (benzersiz)
            $table->string('slug')->unique();

            // Tür/grup: kullanım kolaylığı (ör. usage|pattern|material|feature|size)
            $table->string('type')->nullable()->index();

            // Sıralama / görünürlük
            $table->integer('order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();

            $table->timestamps();
            $table->softDeletes();

            // Foreign key (kendine referans)
            $table->foreign('parent_id')
                  ->references('id')->on('categories')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('categories', function (Blueprint $table) {
            // drop foreign before dropping table (some DB'lerde gerekli)
            $table->dropForeign(['parent_id']);
        });

        Schema::dropIfExists('categories');
    }
}
