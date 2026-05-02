<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_sizes', function (Blueprint $table) {

            // Gereksiz kolonları kaldır
            if (Schema::hasColumn('product_sizes', 'type')) {
                $table->dropColumn('type');
            }

            if (Schema::hasColumn('product_sizes', 'min_length')) {
                $table->dropColumn('min_length');
            }

            if (Schema::hasColumn('product_sizes', 'max_length')) {
                $table->dropColumn('max_length');
            }

            if (Schema::hasColumn('product_sizes', 'step_length')) {
                $table->dropColumn('step_length');
            }

            if (Schema::hasColumn('product_sizes', 'price_per_meter')) {
                $table->dropColumn('price_per_meter');
            }

            // Sabit ölçü için height ekle
            if (!Schema::hasColumn('product_sizes', 'height_cm')) {
                $table->unsignedInteger('height_cm')->nullable()->after('width_cm');
            }
        });
    }

    public function down(): void
    {
        Schema::table('product_sizes', function (Blueprint $table) {

            $table->string('type')->nullable();
            $table->decimal('min_length', 8, 2)->nullable();
            $table->decimal('max_length', 8, 2)->nullable();
            $table->decimal('step_length', 8, 2)->nullable();
            $table->decimal('price_per_meter', 10, 2)->nullable();

            $table->dropColumn('height_cm');
        });
    }
};
