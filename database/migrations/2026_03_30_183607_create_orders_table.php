<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Kullanıcı (guest olabilir)
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('session_id')->nullable();

            // Sipariş numarası
            $table->string('order_number')->unique();

            // 💰 Fiyatlar (multi currency destekli)
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('discount_total', 10, 2)->default(0);
            $table->decimal('shipping_total', 10, 2)->default(0);
            $table->decimal('grand_total', 10, 2);

            // Para birimi (TRY, USD, EUR)
            $table->string('currency', 3);

            // Kupon
            $table->string('coupon_code')->nullable();
            $table->decimal('coupon_discount', 10, 2)->nullable();

            // 📍 Fatura Bilgileri
            $table->string('billing_name');
            $table->string('billing_email');
            $table->string('billing_phone')->nullable();
            $table->string('billing_country');
            $table->string('billing_city');
            $table->string('billing_address');
            $table->string('billing_zip')->nullable();

            // 🚚 Teslimat (ayrı olabilir)
            $table->boolean('is_shipping_different')->default(false);

            $table->string('shipping_name')->nullable();
            $table->string('shipping_country')->nullable();
            $table->string('shipping_city')->nullable();
            $table->string('shipping_address')->nullable();
            $table->string('shipping_zip')->nullable();

            // 💳 Ödeme
            $table->string('payment_method'); // kredi_karti
            $table->string('payment_status')->default('pending'); // pending, paid, failed

            // Sipariş durumu
            $table->string('status')->default('pending'); // pending, processing, completed, cancelled

            // IP ve notlar
            $table->ipAddress('ip_address')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
