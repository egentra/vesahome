<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Frontend\HaliModelleri\HaliModel;

class CategoriesSeeder extends Seeder
{
    public function run()
    {
        DB::transaction(function () {
            // 1) Odaya / Mekana Göre (type = usage)
            $usage = HaliModel::create([
                'name' => ['tr' => 'Odaya / Mekana Göre'],
                'slug' => 'odaya-mekana-gore',
                'type' => 'usage',
                'order' => 10,
                'is_active' => true,
            ]);

            $usageItems = [
                'Yolluk',
                'Salon Halısı',
                'Çocuk & Bebek Halısı',
                'Koridor Halısı',
                'Yatak Odası Halısı',
                'Banyo Halısı',
                'Balkon Halısı',
                'Antre Halısı',
                'Oturma Odası Halısı',
                'Ofis Halısı',
                'Bahçe Halısı',
                'Teras Halısı',
                'Giyinme Odası Halısı',
                'Kilim',
                'Kapı Önü Paspası',
                'Mutfak Halısı',
            ];

            foreach ($usageItems as $i => $title) {
                HaliModel::create([
                    'parent_id' => $usage->id,
                    'name' => ['tr' => $title],
                    'type' => 'usage',
                    'order' => ($i + 1),
                    'is_active' => true,
                ]);
            }

            // 2) Desene Göre Halılar (type = pattern)
            $pattern = HaliModel::create([
                'name' => ['tr' => 'Desene Göre Halılar'],
                'slug' => 'desene-gore-halilar',
                'type' => 'pattern',
                'order' => 20,
                'is_active' => true,
            ]);

            $patternItems = [
                'Yuvarlak Halılar',
                'Modern Halılar',
                'Renkli Halılar',
                'Klasik Halılar',
                'Vintage Halılar',
                'Çizgili Halılar',
                'Çerçeveli Halılar',
                'Düz Halılar',
                'Göbekli Halılar',
                'Geometrik Halılar',
                'Abstract Halılar',
                'İskandinav Halılar',
                'Bordürlü Halılar',
            ];

            foreach ($patternItems as $i => $title) {
                HaliModel::create([
                    'parent_id' => $pattern->id,
                    'name' => ['tr' => $title],
                    'type' => 'pattern',
                    'order' => ($i + 1),
                    'is_active' => true,
                ]);
            }

            // 3) İplik Türüne Göre (type = material)
            $material = HaliModel::create([
                'name' => ['tr' => 'İplik Türüne Göre'],
                'slug' => 'iplik-turune-gore',
                'type' => 'material',
                'order' => 30,
                'is_active' => true,
            ]);

            $materialItems = [
                'Şönil Halı',
                'Jüt Halı',
                'Polipropilen Halı',
                'Polyester Halı',
                'Akrilik Halı',
            ];

            foreach ($materialItems as $i => $title) {
                HaliModel::create([
                    'parent_id' => $material->id,
                    'name' => ['tr' => $title],
                    'type' => 'material',
                    'order' => ($i + 1),
                    'is_active' => true,
                ]);
            }

            // 4) Özelliklerine Göre (type = feature)
            $feature = HaliModel::create([
                'name' => ['tr' => 'Özelliklerine Göre'],
                'slug' => 'ozelliklerine-gore',
                'type' => 'feature',
                'order' => 40,
                'is_active' => true,
            ]);

            $featureItems = [
                'Sisal Halılar',
                'Yıkanabilir Halılar',
                'Kolay Temizlenebilir Halılar',
                'Kaymaz Taban Halılar',
            ];

            foreach ($featureItems as $i => $title) {
                HaliModel::create([
                    'parent_id' => $feature->id,
                    'name' => ['tr' => $title],
                    'type' => 'feature',
                    'order' => ($i + 1),
                    'is_active' => true,
                ]);
            }

            // 5) Halı Ölçüleri (type = size)
            $size = HaliModel::create([
                'name' => ['tr' => 'Halı Ölçüleri'],
                'slug' => 'hali-olculeri',
                'type' => 'size',
                'order' => 50,
                'is_active' => true,
            ]);

            $sizeItems = [
                '3 Metrekare Halı',
                '4 Metrekare Halı',
                '5 Metrekare Halı',
                '6 Metrekare Halı',
                '8 Metrekare Halı',
                '12 Metrekare Halı',
                'Özel Ölçü Halı',
            ];

            foreach ($sizeItems as $i => $title) {
                HaliModel::create([
                    'parent_id' => $size->id,
                    'name' => ['tr' => $title],
                    'type' => 'size',
                    'order' => ($i + 1),
                    'is_active' => true,
                ]);
            }
        }); // end transaction
    }
}
