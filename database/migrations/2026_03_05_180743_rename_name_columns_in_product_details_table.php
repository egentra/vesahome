<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_details', function (Blueprint $table) {

            $table->renameColumn('name', 'detail_name');
            $table->renameColumn('description', 'detail_description');

        });
    }

    public function down(): void
    {
        Schema::table('product_details', function (Blueprint $table) {

            $table->renameColumn('detail_name', 'name');
            $table->renameColumn('detail_description', 'description');

        });
    }
};
