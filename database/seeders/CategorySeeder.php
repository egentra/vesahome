<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run()
    {
        // Foreign key korumasını kaldır
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('categories')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // ==========================
        // 1) ANA KATEGORİLER
        // ==========================
        $parents = [
            [
                'name' => [
                    'tr' => 'Odaya Göre',
                    'en' => 'By Room',
                ],
                'description' => [
                    'tr' => 'Odaya göre kategori açıklaması',
                    'en' => 'Category description by room'
                ],
                'slug' => 'by-room',
                'type' => 'usage',
                'order' => 1,
                'is_active' => true,
                'parent_id' => null,
            ],
            [
                'name' => [
                    'tr' => 'Tarza Göre',
                    'en' => 'By Style',
                ],
                'description' => [
                    'tr' => 'Tarza göre kategori açıklaması',
                    'en' => 'Category description by style'
                ],
                'slug' => 'by-style',
                'type' => 'pattern',
                'order' => 2,
                'is_active' => true,
                'parent_id' => null,
            ],
        ];

        // Ana kategorileri ekle ve ID'leri al
        $parentIds = [];
        foreach ($parents as $p) {
            $parentIds[] = DB::table('categories')->insertGetId([
                'parent_id'  => null,
                'name'       => json_encode($p['name'], JSON_UNESCAPED_UNICODE),
                'description'=> json_encode($p['description'], JSON_UNESCAPED_UNICODE),
                'slug'       => $p['slug'],
                'type'       => $p['type'],
                'order'      => $p['order'],
                'is_active'  => $p['is_active'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ==========================
        // 2) ALT KATEGORİLER
        // ==========================
        $children = [
            [
                'parent_id' => $parentIds[0], // By Room
                'name' => [
                    'tr' => 'Salon',
                    'en' => 'Living Room',
                ],
                'description' => [
                    'tr' => 'Salon kategorisi',
                    'en' => 'Living room category'
                ],
                'slug' => 'living-room',
                'type' => 'usage',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'parent_id' => $parentIds[0],
                'name' => [
                    'tr' => 'Yatak Odası',
                    'en' => 'Bedroom',
                ],
                'description' => [
                    'tr' => 'Yatak odası kategorisi',
                    'en' => 'Bedroom category'
                ],
                'slug' => 'bedroom',
                'type' => 'usage',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'parent_id' => $parentIds[1], // By Style
                'name' => [
                    'tr' => 'Modern',
                    'en' => 'Modern',
                ],
                'description' => [
                    'tr' => 'Modern tarz kategorisi',
                    'en' => 'Modern style category'
                ],
                'slug' => 'modern',
                'type' => 'pattern',
                'order' => 1,
                'is_active' => true,
            ],
        ];

        foreach ($children as $c) {
            DB::table('categories')->insert([
                'parent_id'  => $c['parent_id'],
                'name'       => json_encode($c['name'], JSON_UNESCAPED_UNICODE),
                'description'=> json_encode($c['description'], JSON_UNESCAPED_UNICODE),
                'slug'       => $c['slug'],
                'type'       => $c['type'],
                'order'      => $c['order'],
                'is_active'  => $c['is_active'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
