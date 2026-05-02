<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCollectionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * Collections:
     * - Her koleksiyon bir marka ile ilişkilidir (brand_id).
     * - Koleksiyonun başlık, slug, kısa açıklama, ana görsel, aktiflik, sıra bilgisi tutulur.
     * - 'allow_cutting' => bu koleksiyondaki ürünler için kesme (roll bazlı kesim) seçeneği aktif mi.
     */
    public function up()
    {
        Schema::create('collections', function (Blueprint $table) {
            $table->id();

            // İlişki: marka
            $table->unsignedBigInteger('brand_id')->index();

            $table->string('name', 191);
            $table->string('slug', 191)->unique();
            $table->text('description')->nullable();

            // Opsiyonel ana görsel (path)
            $table->string('image')->nullable();

            // Koleksiyonda rulodan kesim yapılabiliyorsa true
            $table->boolean('allow_cutting')->default(false)->index();

            // Genel durum / sıralama
            $table->integer('order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();

            $table->timestamps();
            $table->softDeletes();

            // Foreign key (markalar tablosu 'brands' olmalı)
            $table->foreign('brand_id')->references('id')->on('brands')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('collections', function (Blueprint $table) {
            // drop FK before dropping table
            if (Schema::hasColumn('collections', 'brand_id')) {
                $table->dropForeign(['brand_id']);
            }
        });

        Schema::dropIfExists('collections');
    }
}
