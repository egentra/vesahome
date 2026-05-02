<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1️⃣ Geçici kolonlar ekle
        Schema::table('products', function (Blueprint $table) {
            $table->json('name_tmp')->nullable();
            $table->json('slug_tmp')->nullable();
            $table->json('description_tmp')->nullable();
        });

        // 2️⃣ Eski verileri JSON formatına çevir
        $products = DB::table('products')->get();

        foreach ($products as $product) {

            DB::table('products')
                ->where('id', $product->id)
                ->update([
                    'name_tmp' => json_encode(['tr' => $product->name]),
                    'slug_tmp' => json_encode(['tr' => $product->slug]),
                    'description_tmp' => json_encode(['tr' => $product->description]),
                ]);
        }

        // 3️⃣ Eski kolonları sil
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['name', 'slug', 'description']);
        });

        // 4️⃣ Yeni kolonları gerçek isimle oluştur
        Schema::table('products', function (Blueprint $table) {
            $table->json('name')->nullable();
            $table->json('slug')->nullable();
            $table->json('description')->nullable();
        });

        // 5️⃣ tmp verileri geri taşı
        $products = DB::table('products')->get();

        foreach ($products as $product) {

            DB::table('products')
                ->where('id', $product->id)
                ->update([
                    'name' => $product->name_tmp,
                    'slug' => $product->slug_tmp,
                    'description' => $product->description_tmp,
                ]);
        }

        // 6️⃣ tmp kolonları sil
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['name_tmp', 'slug_tmp', 'description_tmp']);
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('name')->nullable();
            $table->string('slug')->nullable();
            $table->text('description')->nullable();
        });
    }
};
