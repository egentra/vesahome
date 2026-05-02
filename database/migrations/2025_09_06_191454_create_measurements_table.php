<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateMeasurementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * Table purpose:
     * - Store ready measurements (En x Boy) in centimeters.
     * - Provide stored/computed fields for width_in (inches), height_in (inches) and area_m2 (square meters).
     *
     * Notes:
     * - For MySQL we create GENERATED (STORED) columns so DB otomatik hesaplar değerleri.
     * - For other DB drivers (or older MySQL) we fallback to nullable numeric columns and
     *   application code should fill them on insert/update (model mutators or observers).
     */
    public function up()
    {
        Schema::create('measurements', function (Blueprint $table) {
            $table->id();

            // Optional human-friendly label (e.g. "120x180 cm", or "Salon 120x180")
            $table->string('name')->nullable();

            // Width (En) and Height (Boy) in centimeters (precision 2 decimals)
            // e.g. 120.00 cm
            $table->decimal('width_cm', 8, 2)->default(0);
            $table->decimal('height_cm', 8, 2)->default(0);

            // We'll attempt to create computed columns for inches and m2 below (driver dependent).
            // Create placeholders now (these will be replaced/altered to GENERATED on MySQL).
            $table->decimal('width_in', 10, 2)->nullable();
            $table->decimal('height_in', 10, 2)->nullable();
            $table->decimal('area_m2', 12, 4)->nullable();

            // Optional slug for URL / admin use
            $table->string('slug')->nullable()->unique();

            // Metadata
            $table->integer('order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();

            $table->timestamps();
            $table->softDeletes();
        });

        // If MySQL, convert width_in/height_in/area_m2 to GENERATED (STORED) columns
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            // Use DB::statement to ALTER TABLE and redefine computed columns (MySQL GENERATED STORED)
            // width_in = width_cm / 2.54
            // height_in = height_cm / 2.54
            // area_m2 = (width_cm / 100) * (height_cm / 100)
            //
            // We use DECIMAL(10,2) for inches and DECIMAL(12,4) for area (m²).
            $tableName = DB::getTablePrefix() . 'measurements';

            // MySQL requires that column doesn't already exist when adding as generated, so we drop then add.
            DB::statement("
                ALTER TABLE `{$tableName}`
                    MODIFY COLUMN `width_in` DECIMAL(10,2) GENERATED ALWAYS AS ((width_cm / 2.54)) STORED,
                    MODIFY COLUMN `height_in` DECIMAL(10,2) GENERATED ALWAYS AS ((height_cm / 2.54)) STORED,
                    MODIFY COLUMN `area_m2` DECIMAL(12,4) GENERATED ALWAYS AS (((width_cm / 100) * (height_cm / 100))) STORED;
            ");
        }

        // For other drivers we keep the nullable numeric columns and expect application layer to fill them.
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        $driver = DB::getDriverName();
        $tableName = DB::getTablePrefix() . 'measurements';

        if ($driver === 'mysql') {
            // If generated columns exist, convert them back to plain numeric columns before dropping table
            DB::statement("
                ALTER TABLE `{$tableName}`
                    MODIFY COLUMN `width_in` DECIMAL(10,2) NULL,
                    MODIFY COLUMN `height_in` DECIMAL(10,2) NULL,
                    MODIFY COLUMN `area_m2` DECIMAL(12,4) NULL;
            ");
        }

        Schema::dropIfExists('measurements');
    }
}
