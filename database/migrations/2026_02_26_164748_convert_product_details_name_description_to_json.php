<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1️⃣ Geçici kolonlar
        Schema::table('product_details', function (Blueprint $table) {
            $table->json('name_tmp')->nullable();
            $table->json('description_tmp')->nullable();
        });

        // 2️⃣ Mevcut verileri JSON formatına çevir
        $details = DB::table('product_details')->get();

        foreach ($details as $detail) {
            DB::table('product_details')
                ->where('id', $detail->id)
                ->update([
                    'name_tmp' => json_encode(['tr' => $detail->name]),
                    'description_tmp' => json_encode(['tr' => $detail->description]),
                ]);
        }

        // 3️⃣ Eski kolonları sil
        Schema::table('product_details', function (Blueprint $table) {
            $table->dropColumn(['name', 'description']);
        });

        // 4️⃣ Yeni JSON kolonları oluştur
        Schema::table('product_details', function (Blueprint $table) {
            $table->json('name')->nullable();
            $table->json('description')->nullable();
        });

        // 5️⃣ JSON veriyi geri taşı
        $details = DB::table('product_details')->get();

        foreach ($details as $detail) {
            DB::table('product_details')
                ->where('id', $detail->id)
                ->update([
                    'name' => $detail->name_tmp,
                    'description' => $detail->description_tmp,
                ]);
        }

        // 6️⃣ Geçici kolonları sil
        Schema::table('product_details', function (Blueprint $table) {
            $table->dropColumn(['name_tmp', 'description_tmp']);
        });
    }

    public function down(): void
    {
        Schema::table('product_details', function (Blueprint $table) {
            $table->string('name')->nullable();
            $table->text('description')->nullable();
        });
    }
};
