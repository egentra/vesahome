<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('approved_at')->nullable()->after('status');
            $table->timestamp('shipped_at')->nullable()->after('approved_at');
            $table->timestamp('delivered_at')->nullable()->after('shipped_at');

            $table->string('shipping_tracking_number')->nullable()->after('delivered_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'approved_at',
                'shipped_at',
                'delivered_at',
                'shipping_tracking_number',
            ]);
        });
    }
};

