<?php
// config/locales.php
return [
    'supported' => ['tr','en','it','de','fr','es','pl','ar','ru'],

    // Country ISO (ALPHA-2) -> preferred locale
    'country_to_locale' => [

        // Turkish
        'TR' => 'tr',
        'CY' => 'tr', // Kıbrıs (Türkçe konuşan nüfus için tercih)

        // English ( büyük grup: UK/US ve başlıca anglofona ülkeler )
        'GB' => 'en',
        'US' => 'en',
        'IE' => 'en',
        'AU' => 'en',
        'CA' => 'en',
        'NZ' => 'en',
        'ZA' => 'en',
        'IN' => 'en',
        'NG' => 'en',
        'PK' => 'en',
        'PH' => 'en',
        'SG' => 'en',
        'JM' => 'en',
        'TT' => 'en',
        'BB' => 'en',
        'BS' => 'en',
        'BZ' => 'en',
        'GY' => 'en',

        // Italian
        'IT' => 'it',
        'SM' => 'it', // San Marino
        'VA' => 'it', // Vatican City

        // German
        'DE' => 'de',
        'AT' => 'de',
        'LI' => 'de',
        'LU' => 'de', // Lüksemburg (çok dilli ama Almanca yaygın)
        'BE' => 'de', // Belçika (bölgesel)

        // French (Avrupa + büyük kısmı Afrika + Kanada, Monako vb.)
        'FR' => 'fr',
        'MC' => 'fr',

        // Afrika (francophone)
        'SN' => 'fr',
        'CI' => 'fr',
        'BF' => 'fr',
        'ML' => 'fr',
        'NE' => 'fr',
        'TD' => 'fr',
        'BJ' => 'fr',
        'CG' => 'fr',
        'CD' => 'fr',
        'CM' => 'fr',
        'GA' => 'fr',
        'GN' => 'fr',
        'TG' => 'fr',
        'MG' => 'fr',
        'KM' => 'fr',
        'RW' => 'fr',
        'BI' => 'fr',
        'SC' => 'fr',
        'YT' => 'fr',

        // Spanish (Spain + Latin America + Equatorial Guinea)
        'ES' => 'es',
        'MX' => 'es',
        'AR' => 'es',
        'CO' => 'es',
        'PE' => 'es',
        'VE' => 'es',
        'CL' => 'es',
        'EC' => 'es',
        'GT' => 'es',
        'CU' => 'es',
        'BO' => 'es',
        'DO' => 'es',
        'HN' => 'es',
        'PY' => 'es',
        'SV' => 'es',
        'NI' => 'es',
        'CR' => 'es',
        'PA' => 'es',
        'UY' => 'es',
        'PR' => 'es',
        'GQ' => 'es', // Equatorial Guinea (İspanyolca resmi)

        // Polish
        'PL' => 'pl',

        // Arabic — başlıca Arapça konuşulan/arapçanın resmi olduğu ülkeler
        'SA' => 'ar', // Suudi Arabistan
        'AE' => 'ar', // Birleşik Arap Emirlikleri
        'EG' => 'ar', // Mısır
        'DZ' => 'ar', // Cezayir
        'MA' => 'ar', // Fas
        'TN' => 'ar', // Tunus
        'IQ' => 'ar', // Irak
        'JO' => 'ar', // Ürdün
        'LB' => 'ar', // Lübnan
        'KW' => 'ar', // Kuveyt
        'BH' => 'ar', // Bahreyn
        'OM' => 'ar', // Umman
        'QA' => 'ar', // Katar
        'YE' => 'ar', // Yemen
        'PS' => 'ar', // Filistin
        'SD' => 'ar', // Sudan
        'SY' => 'ar', // Suriye
        'LY' => 'ar', // Libya
        'MR' => 'ar', // Moritanya
        'SO' => 'ar', // Somali (aynı zamanda Somalice; Arapça resmi/sık kullanım)
        'DJ' => 'ar', // Cibuti (Arapça ve Fransızca)
        'ER' => 'ar', // Eritre (Arapça yaygın/resmi statü durumuna göre)

        // Russian — başlıca Rusça konuşulan / Rusçanın yaygın olduğu ülkeler
        'RU' => 'ru', // Russia
        'BY' => 'ru', // Belarus
        'KZ' => 'ru', // Kazakhstan
        'KG' => 'ru', // Kyrgyzstan
        'MD' => 'ru', // Moldova (transnistria vs kullanım)
        'AM' => 'ru', // Armenia (Rusça yaygın)
        'AZ' => 'ru', // Azerbaijan (Rusça yaygın)
        'TJ' => 'ru', // Tajikistan (Rusça yaygın)
        'UZ' => 'ru', // Uzbekistan (Rusça yaygın)
        'UA' => 'ru', // Ukraine (Rusça yaygın — kullanım politik/tercih bazlı olabilir)

        // Multilingual / özel durum: İsviçre
        'CH' => null, // Çok dilli — uygulama mantığına göre ele al

        // Diğerleri: default 'en' olarak değerlendirilecek
    ],

    'fallback' => 'en',

    /** Yönetim panelinde içerik girişi yalnızca bu dilde; diğer diller otomatik çeviri ile doldurulur. */
    'admin_input_locale' => 'tr',

    'route_segments' => [

    'product' => [
        'tr' => 'urundetay',
        'en' => 'productdetail',
        'it' => 'dettaglioprodotto',
        'de' => 'produktdetail',
        'fr' => 'detailproduit',
        'es' => 'detalleproducto',
        'pl' => 'szczegolyproduktu',
        'ar' => 'تفاصيل-المنتج',
        'ru' => 'detaliprodukta',
    ],

    'category' => [
        'tr' => 'kategori',
        'en' => 'category',
        'it' => 'categoria',
        'de' => 'kategorie',
        'fr' => 'categorie',
        'es' => 'categoria',
        'pl' => 'kategoria',
        'ar' => 'فئة',
        'ru' => 'kategoriya',
    ],

    'categories' => [
        'tr' => 'kategoriler',
        'en' => 'categories',
        'it' => 'categorie',
        'de' => 'kategorien',
        'fr' => 'categories',
        'es' => 'categorias',
        'pl' => 'kategorie',
        'ar' => 'الفئات',
        'ru' => 'kategorii',
    ],

],
];
