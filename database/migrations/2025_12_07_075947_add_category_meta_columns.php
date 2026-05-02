<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCategoryMetaColumns extends Migration
{
    public function up()
    {
        Schema::table('categories', function (Blueprint $table) {

            // Görseller
            $table->string('banner_image')->nullable()->after('description');
            $table->string('thumbnail')->nullable()->after('banner_image');

            // SEO meta
            $table->string('seo_title')->nullable()->after('thumbnail');
            $table->text('seo_description')->nullable()->after('seo_title');
            $table->text('seo_keywords')->nullable()->after('seo_description');
        });
    }

    public function down()
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn([
                'banner_image',
                'thumbnail',
                'seo_title',
                'seo_description',
                'seo_keywords',
            ]);
        });
    }
}
