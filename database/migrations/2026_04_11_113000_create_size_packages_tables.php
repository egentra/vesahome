<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('size_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('size_package_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('size_package_id')->constrained('size_packages')->cascadeOnDelete();
            $table->string('sale_type')->default('fixed'); // fixed|roll
            $table->string('label');
            $table->unsignedInteger('width_cm')->nullable();
            $table->unsignedInteger('height_cm')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('size_package_items');
        Schema::dropIfExists('size_packages');
    }
};

