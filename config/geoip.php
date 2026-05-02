<?php

return [

    'log_failures' => true,

    'include_currency' => true,

    // Default service -> maxmind_database olarak ayarlıyoruz
    'service' => 'maxmind_database',

    'services' => [

        'maxmind_database' => [
            'class' => \Torann\GeoIP\Services\MaxMindDatabase::class,

            // Dosya adını ve klasörü netleştirdim (storage/app/geoip/ içinde tutacağız)
            'database_path' => storage_path('app/geoip/GeoLite2-City.mmdb'),

            // update_url'ı edition ve license_key üzerinden dinamik yap
            'update_url' => sprintf(
                'https://download.maxmind.com/app/geoip_download?edition_id=%s&license_key=%s&suffix=tar.gz',
                env('MAXMIND_EDITION', 'GeoLite2-City'),
                env('MAXMIND_LICENSE_KEY')
            ),

            // Döndürülen isimler için kullanılacak diller (bunu genişlettim)
            'locales' => ['en','tr','it','de','fr','es','pl'],
        ],

        'maxmind_api' => [
            'class' => \Torann\GeoIP\Services\MaxMindWebService::class,
            'user_id' => env('MAXMIND_USER_ID'),
            'license_key' => env('MAXMIND_LICENSE_KEY'),
            'locales' => ['en','tr','it','de','fr','es','pl'],
        ],

        // Diğer servisler olduğu gibi kalabilir
        'ipgeolocation' => [
            'class' => \Torann\GeoIP\Services\IPGeoLocation::class,
            'secure' => true,
            'key' => env('IPGEOLOCATION_KEY'),
            'continent_path' => storage_path('app/continents.json'),
            'lang' => 'en',
        ],

        'ipdata' => [
            'class' => \Torann\GeoIP\Services\IPData::class,
            'key' => env('IPDATA_API_KEY'),
            'secure' => true,
        ],

        'ipfinder' => [
            'class' => \Torann\GeoIP\Services\IPFinder::class,
            'key' => env('IPFINDER_API_KEY'),
            'secure' => true,
            'locales' => ['en'],
        ],

    ],

    // cache: 'all' uygun; ama cache_expires'ı dakika olarak 1440 (24 saat) yapmanı öneririm
    'cache' => 'all',

    // Eğer cache driver'ınız file/database ise cache_tags desteklenmez => boş bırakmak sorun çıkarmaz
    'cache_tags' => [],

    // dakika cinsinden (24 saat öneri)
    'cache_expires' => 24 * 60,

    'default_location' => [
        'ip' => '127.0.0.0',
        'iso_code' => 'US',
        'country' => 'United States',
        'city' => 'New Haven',
        'state' => 'CT',
        'state_name' => 'Connecticut',
        'postal_code' => '06510',
        'lat' => 41.31,
        'lon' => -72.92,
        'timezone' => 'America/New_York',
        'continent' => 'NA',
        'default' => true,
        'currency' => 'USD',
    ],

];
