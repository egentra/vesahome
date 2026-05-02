<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_details', function (Blueprint $table) {
            if (!Schema::hasColumn('product_details', 'ar_glb_url')) {
                $table->string('ar_glb_url')->nullable()->after('images');
            }
            if (!Schema::hasColumn('product_details', 'ar_usdz_url')) {
                $table->string('ar_usdz_url')->nullable()->after('ar_glb_url');
            }
        });
    }

    public function down(): void
    {
        Schema::table('product_details', function (Blueprint $table) {
            if (Schema::hasColumn('product_details', 'ar_usdz_url')) {
                $table->dropColumn('ar_usdz_url');
            }
            if (Schema::hasColumn('product_details', 'ar_glb_url')) {
                $table->dropColumn('ar_glb_url');
            }
        });
    }
};
