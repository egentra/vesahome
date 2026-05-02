<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('product_details', function (Blueprint $table) {
            $table->json('tags')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('product_details', function (Blueprint $table) {
            $table->longText('tags')->nullable()->change();
        });
    }
};
