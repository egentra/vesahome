<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('banner_sliders', function (Blueprint $table) {
            $table->json('product_link')->nullable()->after('button_link');
            $table->json('discount_label')->nullable()->after('discount_percent');
        });
    }

    public function down(): void
    {
        Schema::table('banner_sliders', function (Blueprint $table) {
            $table->dropColumn(['product_link', 'discount_label']);
        });
    }
};
