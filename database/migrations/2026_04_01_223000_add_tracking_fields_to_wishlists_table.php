<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wishlists', function (Blueprint $table) {
            if (!Schema::hasColumn('wishlists', 'notify_on_price_drop')) {
                $table->boolean('notify_on_price_drop')->default(true)->after('status');
            }

            if (!Schema::hasColumn('wishlists', 'removed_at')) {
                $table->timestamp('removed_at')->nullable()->after('updated_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('wishlists', function (Blueprint $table) {
            if (Schema::hasColumn('wishlists', 'notify_on_price_drop')) {
                $table->dropColumn('notify_on_price_drop');
            }

            if (Schema::hasColumn('wishlists', 'removed_at')) {
                $table->dropColumn('removed_at');
            }
        });
    }
};

