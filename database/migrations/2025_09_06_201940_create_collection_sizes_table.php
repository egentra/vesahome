<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCollectionSizesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * collection_sizes:
     * - Her kayıt bir koleksiyona aittir (collection_id).
     * - Tip: 'roll' | 'measurement' | 'custom' (ileride genişletilebilir).
     * - Eğer tip = 'roll' ise roll_id dolu olur (rolls tablosundan FK).
     * - Eğer tip = 'measurement' ise measurement_id dolu olur (measurements tablosundan FK).
     * - Eğer tip = 'custom' ise width_cm/height_cm girilir (serbest).
     * - label: admin tarafından görünür kısa etiket (ör: "80XRulo" veya "120x180")
     */
    public function up()
    {
        Schema::create('collection_sizes', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('collection_id')->index();

            // type: 'roll' | 'measurement' | 'custom'
            $table->string('type', 30)->default('custom')->index();

            // FK referansları (opsiyonel, tip'e göre kullan)
            $table->unsignedBigInteger('roll_id')->nullable()->index();
            $table->unsignedBigInteger('measurement_id')->nullable()->index();

            // Custom ölçü alanları (cm)
            $table->decimal('width_cm', 8, 2)->nullable();
            $table->decimal('height_cm', 8, 2)->nullable();

            // Görünen etiket / isim (opsiyonel)
            $table->string('label')->nullable();

            $table->integer('order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();

            $table->timestamps();
            $table->softDeletes();

            // Foreign keys: collection -> collections (cascade), roll -> rolls (set null), measurement -> measurements (set null)
            $table->foreign('collection_id')->references('id')->on('collections')->onDelete('cascade');

            // Eğer rolls / measurements tabloları mevcutsa FK ekleyelim; yoksa migration hata verebilir.
            // Biz burada güvenli davranıp önce varlık kontrolü yapamayız; genelde rolls ve measurements var.
            $table->foreign('roll_id')->references('id')->on('rolls')->onDelete('set null');
            $table->foreign('measurement_id')->references('id')->on('measurements')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('collection_sizes', function (Blueprint $table) {
            if (Schema::hasColumn('collection_sizes', 'collection_id')) {
                $table->dropForeign(['collection_id']);
            }
            if (Schema::hasColumn('collection_sizes', 'roll_id')) {
                $table->dropForeign(['roll_id']);
            }
            if (Schema::hasColumn('collection_sizes', 'measurement_id')) {
                $table->dropForeign(['measurement_id']);
            }
        });

        Schema::dropIfExists('collection_sizes');
    }
}
