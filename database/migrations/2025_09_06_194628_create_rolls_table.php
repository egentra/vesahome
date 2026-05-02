<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRollsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * Notes:
     * - Only width (en) is stored in cm because roll uzunluğu/uzunluk-taşımı
     *   özel siparişlerde "sonsuz" gibi davranır. Dolayısıyla inç/m² hesaplaması yapılmaz.
     * - 'name' veya 'label' alanı admin tarafından (veya model boot() içinde) "80XRulo" gibi
     *   okunabilir metinle doldurulabilir. Burada nullable bırakıyorum.
     */
    public function up()
    {
        Schema::create('rolls', function (Blueprint $table) {
            $table->id();

            // Opsiyonel insan okunur başlık (ör. "80XRulo")
            $table->string('name')->nullable();

            // Width (en) in centimeters (precision: 2 decimals)
            $table->decimal('width_cm', 8, 2)->default(0);

            // Opsiyonel gösterim alanı (kısaltma/etiket), admin isterse kullanır
            $table->string('label')->nullable();

            // URL slug (opsiyonel, benzersizse faydalıdır)
            $table->string('slug')->nullable()->unique();

            $table->integer('order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('rolls');
    }
}
