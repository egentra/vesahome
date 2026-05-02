<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('product_details', function (Blueprint $table) {
            // Eğer tablo zaten doluysa, nullable başlamak daha güvenlidir
            $table->unsignedBigInteger('brand_id')->nullable()->after('category_id');

            // Eğer brand tablon mevcutsa foreign key tanımlayabilirsin
            $table->foreign('brand_id')
                  ->references('id')
                  ->on('brands')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('product_details', function (Blueprint $table) {
            $table->dropForeign(['brand_id']);
            $table->dropColumn('brand_id');
        });
    }
};
