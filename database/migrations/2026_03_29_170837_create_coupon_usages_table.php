<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('coupon_usages', function (Blueprint $table) {
            $table->id();

            // Kupon ilişkisi
            $table->foreignId('coupon_id')->constrained()->cascadeOnDelete();

            // Kullanıcı (ARTIK ZORUNLU)
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Sipariş bağlantısı (opsiyonel ama önerilir)
            $table->string('order_id')->nullable()->index();

            // Bu kullanımda yapılan indirim
            $table->decimal('discount_amount', 10, 2);

            // Kullanım zamanı
            $table->timestamp('used_at')->useCurrent();

            $table->timestamps();

            // 🔥 Performans için indexler
            $table->index(['coupon_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupon_usages');
    }
};
