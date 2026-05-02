<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_details', function (Blueprint $table) {

            if (Schema::hasColumn('product_details', 'name')) {
                $table->dropColumn('name');
            }

            if (Schema::hasColumn('product_details', 'description')) {
                $table->dropColumn('description');
            }

        });
    }

    public function down(): void
    {
        Schema::table('product_details', function (Blueprint $table) {

            $table->json('name')->nullable();
            $table->json('description')->nullable();

        });
    }
};
