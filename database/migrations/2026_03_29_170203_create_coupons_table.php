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
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();

            // Kupon kodu
            $table->string('code')->unique();

            // İndirim tipi (fixed / percent)
            $table->enum('type', ['fixed', 'percent']);

            // İndirim değeri (örn: 1000 TL veya %10)
            $table->decimal('value', 10, 2);

            // Sabit indirimlerde para birimi
            $table->enum('currency', ['TRY', 'USD', 'EUR'])->nullable();

            // Maksimum indirim (özellikle yüzde için)
            $table->decimal('max_discount_amount', 10, 2)->nullable();

            // Minimum sepet tutarı
            $table->decimal('min_cart_amount', 10, 2)->nullable();

            // Toplam kullanım limiti
            $table->integer('usage_limit')->nullable();

            // Kullanıcı başı kullanım limiti
            $table->integer('usage_per_user')->nullable();

            // Kaç kere kullanıldı
            $table->integer('used_count')->default(0);

            // Toplam yapılan indirim
            $table->decimal('total_discount_amount', 12, 2)->default(0);

            // Geçerlilik tarihleri
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('expires_at')->nullable();

            // Aktif / pasif
            $table->boolean('is_active')->default(true);

            // Açıklama (admin panel için)
            $table->string('description')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
