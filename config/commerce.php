<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Locale → varsayılan para birimi (GeoIP yok / localhost)
    |--------------------------------------------------------------------------
    */
    'locales_eur' => ['de', 'fr', 'it', 'es', 'pl'],

    /*
    |--------------------------------------------------------------------------
    | Bu ülkelerden gelen ziyaretçilere vitrin fiyatı USD (önce kontrol edilir)
    |--------------------------------------------------------------------------
    */
    'countries_usd_pricing' => [
        'US', 'CA', 'GB', 'AU', 'NZ', 'MX', 'BR', 'AR', 'CL', 'CO', 'JP', 'KR', 'SG', 'HK', 'IN',
    ],

    /*
    |--------------------------------------------------------------------------
    | Avrupa vitrin fiyatı EUR (Euro bölgesi + yaygın EUR listesi)
    |--------------------------------------------------------------------------
    */
    'countries_eur_pricing' => [
        'AT', 'BE', 'BG', 'HR', 'CY', 'CZ', 'DK', 'EE', 'FI', 'FR', 'DE', 'GR', 'HU', 'IE', 'IT',
        'LV', 'LT', 'LU', 'MT', 'NL', 'PL', 'PT', 'RO', 'SK', 'SI', 'ES', 'SE', 'CH', 'IS', 'LI', 'NO',
        'AD', 'MC', 'SM', 'VA',
    ],

];
