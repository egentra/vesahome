<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1) Make existing string data valid JSON (wrap into {"tr": ...})
        DB::table('collections')->orderBy('id')->chunkById(200, function ($rows) {
            foreach ($rows as $row) {
                $name = isset($row->name) ? (string) $row->name : '';
                $slug = isset($row->slug) ? (string) $row->slug : '';
                $description = $row->description !== null ? (string) $row->description : null;

                // If already JSON-ish, skip (best-effort)
                $nameIsJson = is_string($name) && str_starts_with(ltrim($name), '{');
                $slugIsJson = is_string($slug) && str_starts_with(ltrim($slug), '{');
                $descIsJson = is_string($description) && str_starts_with(ltrim($description), '{');

                DB::table('collections')->where('id', $row->id)->update([
                    'name' => $nameIsJson ? $name : json_encode(['tr' => $name], JSON_UNESCAPED_UNICODE),
                    'slug' => $slugIsJson ? $slug : json_encode(['tr' => $slug], JSON_UNESCAPED_UNICODE),
                    'description' => $description === null
                        ? null
                        : ($descIsJson ? $description : json_encode(['tr' => $description], JSON_UNESCAPED_UNICODE)),
                ]);
            }
        });

        // 2) Drop unique index on slug (JSON cannot be unique indexed)
        Schema::table('collections', function (Blueprint $table) {
            // default name from migration: collections_slug_unique
            try {
                $table->dropUnique('collections_slug_unique');
            } catch (\Throwable) {
                // ignore if index name differs / already dropped
            }
        });

        // 3) Change columns to JSON
        Schema::table('collections', function (Blueprint $table) {
            $table->json('name')->change();
            $table->json('slug')->change();
            $table->json('description')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Best-effort rollback: convert back to string, keeping TR value.
        Schema::table('collections', function (Blueprint $table) {
            $table->string('name', 191)->change();
            $table->string('slug', 191)->change();
            $table->text('description')->nullable()->change();
        });

        DB::table('collections')->orderBy('id')->chunkById(200, function ($rows) {
            foreach ($rows as $row) {
                $name = is_string($row->name) ? json_decode($row->name, true) : null;
                $slug = is_string($row->slug) ? json_decode($row->slug, true) : null;
                $desc = is_string($row->description) ? json_decode($row->description, true) : null;

                DB::table('collections')->where('id', $row->id)->update([
                    'name' => is_array($name) ? (string) ($name['tr'] ?? reset($name) ?? '') : (string) ($row->name ?? ''),
                    'slug' => is_array($slug) ? (string) ($slug['tr'] ?? reset($slug) ?? '') : (string) ($row->slug ?? ''),
                    'description' => is_array($desc) ? (string) ($desc['tr'] ?? reset($desc) ?? '') : $row->description,
                ]);
            }
        });

        Schema::table('collections', function (Blueprint $table) {
            try {
                $table->unique('slug');
            } catch (\Throwable) {
                // ignore
            }
        });
    }
};

