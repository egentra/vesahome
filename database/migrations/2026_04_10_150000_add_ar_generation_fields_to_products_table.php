<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'ar_generation_status')) {
                $table->string('ar_generation_status', 20)->default('pending')->after('is_active');
            }
            if (!Schema::hasColumn('products', 'ar_last_error')) {
                $table->text('ar_last_error')->nullable()->after('ar_generation_status');
            }
            if (!Schema::hasColumn('products', 'ar_generated_at')) {
                $table->timestamp('ar_generated_at')->nullable()->after('ar_last_error');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'ar_generated_at')) {
                $table->dropColumn('ar_generated_at');
            }
            if (Schema::hasColumn('products', 'ar_last_error')) {
                $table->dropColumn('ar_last_error');
            }
            if (Schema::hasColumn('products', 'ar_generation_status')) {
                $table->dropColumn('ar_generation_status');
            }
        });
    }
};
