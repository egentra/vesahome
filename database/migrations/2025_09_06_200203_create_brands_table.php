<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBrandsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * Fields:
     * - name: Marka adı (görünen başlık)
     * - logo: Logo dosya yolu (public disk'e göre saklanır, örn: 'brands/logo.png')
     * - origin: Menşei / üretildiği yer (serbest metin, örn: "Türkiye")
     * - origin_country_code: (opsiyonel) ISO ALPHA-2 ülke kodu, aramalarda/filtrelemede kullanılabilir
     * - slug: URL/SEO için benzersiz anahtar
     * - order: sıralama
     * - is_active: gösterilsin mi
     */
    public function up()
    {
        Schema::create('brands', function (Blueprint $table) {
            $table->id();

            $table->string('name', 191);
            $table->string('logo')->nullable()->comment('Logo dosya yolu (storage public / disk)');
            $table->string('origin')->nullable()->comment('Menşei (serbest metin)');
            $table->char('origin_country_code', 2)->nullable()->comment('ISO ALPHA-2 ülke kodu (opsiyonel)');

            $table->string('slug', 191)->unique();
            $table->integer('order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();

            $table->timestamps();
            $table->softDeletes();
        });

        // Ek indeks önerisi: isim bazlı aramalarda hız için (opsiyonel)
        // Schema::table('brands', function (Blueprint $table) {
        //     $table->index('name');
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('brands');
    }
}
