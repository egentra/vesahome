<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Merchant Credentials
    |--------------------------------------------------------------------------
    */
    'merchant_id' => env('PAYTR_MERCHANT_ID'),
    'merchant_key' => env('PAYTR_MERCHANT_KEY'),
    'merchant_salt' => env('PAYTR_MERCHANT_SALT'),

    /*
    |--------------------------------------------------------------------------
    | API Endpoints
    |--------------------------------------------------------------------------
    */
    'token_api_url' => env('PAYTR_TOKEN_API_URL', 'https://www.paytr.com/odeme/api/get-token'),
    'iframe_base_url' => env('PAYTR_IFRAME_BASE_URL', 'https://www.paytr.com/odeme/guvenli/'),
    'direct_api_url' => env('PAYTR_DIRECT_API_URL', 'https://www.paytr.com/odeme'),

    /*
    |--------------------------------------------------------------------------
    | Runtime Behavior
    |--------------------------------------------------------------------------
    */
    'test_mode' => (int) env('PAYTR_TEST_MODE', false),
    'debug_on' => (int) env('PAYTR_DEBUG_ON', false),
    'timeout_limit' => (int) env('PAYTR_TIMEOUT_LIMIT', 30),
    'no_installment' => (int) env('PAYTR_NO_INSTALLMENT', 0),
    'max_installment' => (int) env('PAYTR_MAX_INSTALLMENT', 0),
    'non_3d' => (int) env('PAYTR_NON_3D', 0),
    'non3d_test_failed' => (int) env('PAYTR_NON3D_TEST_FAILED', 0),
    'user_ip_override' => env('PAYTR_USER_IP', ''),
    'default_currency' => env('PAYTR_DEFAULT_CURRENCY', 'TL'),
    'lang_fallback' => env('PAYTR_LANG_FALLBACK', 'tr'),

    /*
    |--------------------------------------------------------------------------
    | Currency Mapping (System -> PAYTR)
    |--------------------------------------------------------------------------
    | Your system currencies are TRY / USD / EUR.
    | PAYTR accepts TL(TRY), USD, EUR, GBP, RUB.
    */
    'currency_map' => [
        'TRY' => 'TL',
        'TL' => 'TL',
        'USD' => 'USD',
        'EUR' => 'EUR',
    ],

    /*
    |--------------------------------------------------------------------------
    | Language Mapping (App Locale -> PAYTR lang)
    |--------------------------------------------------------------------------
    | PAYTR supports tr/en on checkout interface.
    */
    'lang_map' => [
        'tr' => 'tr',
        'en' => 'en',
        'de' => 'en',
        'fr' => 'en',
        'it' => 'en',
        'es' => 'en',
        'pl' => 'en',
        'ru' => 'en',
        'ar' => 'en',
    ],

    /*
    |--------------------------------------------------------------------------
    | Redirect / Callback URLs
    |--------------------------------------------------------------------------
    | Keep callback as a non-locale fixed endpoint.
    */
    'merchant_ok_url' => env('PAYTR_MERCHANT_OK_URL', env('APP_URL') . '/payment/paytr/ok'),
    'merchant_fail_url' => env('PAYTR_MERCHANT_FAIL_URL', env('APP_URL') . '/payment/paytr/fail'),
    'callback_url' => env('PAYTR_CALLBACK_URL', env('APP_URL') . '/payment/paytr/callback'),
];

