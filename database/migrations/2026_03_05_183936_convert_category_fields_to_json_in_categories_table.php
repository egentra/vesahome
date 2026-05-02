<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {

        // Önce mevcut verileri TR json formatına al
        $categories = DB::table('categories')->get();

        foreach ($categories as $cat) {

            DB::table('categories')
                ->where('id', $cat->id)
                ->update([
                    'name' => json_encode(['tr' => $cat->name], JSON_UNESCAPED_UNICODE),
                    'description' => json_encode(['tr' => $cat->description], JSON_UNESCAPED_UNICODE),
                    'seo_title' => json_encode(['tr' => $cat->seo_title], JSON_UNESCAPED_UNICODE),
                    'seo_description' => json_encode(['tr' => $cat->seo_description], JSON_UNESCAPED_UNICODE),
                    'seo_keywords' => json_encode(['tr' => $cat->seo_keywords], JSON_UNESCAPED_UNICODE),
                    'slug' => json_encode(['tr' => $cat->slug], JSON_UNESCAPED_UNICODE),
                ]);
        }

        // kolon tiplerini JSON yap
        Schema::table('categories', function (Blueprint $table) {

            $table->json('name')->change();
            $table->json('description')->nullable()->change();
            $table->json('seo_title')->nullable()->change();
            $table->json('seo_description')->nullable()->change();
            $table->json('seo_keywords')->nullable()->change();
            $table->json('slug')->change();

        });
    }

    public function down(): void
    {

        Schema::table('categories', function (Blueprint $table) {

            $table->longText('name')->change();
            $table->longText('description')->nullable()->change();
            $table->text('seo_title')->nullable()->change();
            $table->text('seo_description')->nullable()->change();
            $table->text('seo_keywords')->nullable()->change();
            $table->string('slug')->change();

        });

    }
};
