<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();

            $table->string('provider', 30)->default('paytr');
            $table->string('merchant_oid', 64)->unique();
            $table->string('status', 30)->default('created');

            $table->unsignedBigInteger('amount_minor')->nullable();
            $table->string('currency', 5)->nullable();
            $table->string('locale', 10)->nullable();
            $table->boolean('test_mode')->default(false);

            $table->text('request_payload')->nullable();
            $table->text('response_payload')->nullable();
            $table->text('callback_payload')->nullable();

            $table->string('failed_reason_code', 50)->nullable();
            $table->text('failed_reason_msg')->nullable();

            $table->timestamp('paid_at')->nullable();
            $table->timestamp('failed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_attempts');
    }
};
