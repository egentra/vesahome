<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_product', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['product_id', 'category_id']);
            $table->index(['category_id', 'product_id']);
        });

        // Eski category_id verilerini pivot tabloya taşı
        $rows = DB::table('products')
            ->select('id as product_id', 'category_id')
            ->whereNotNull('category_id')
            ->get();

        foreach ($rows as $row) {
            DB::table('category_product')->updateOrInsert(
                [
                    'product_id' => (int) $row->product_id,
                    'category_id' => (int) $row->category_id,
                ],
                [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('category_product');
    }
};

