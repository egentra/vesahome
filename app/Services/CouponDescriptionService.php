<?php

namespace App\Services;

use Carbon\Carbon;

class CouponDescriptionService
{
    public static function generate(array $data, string $locale = 'tr'): string
    {
        Carbon::setLocale($locale);

        $lines = [];

        /*
        |--------------------------------------------------------------------------
        | FORMAT HELPERS
        |--------------------------------------------------------------------------
        */

        $formatDate = fn($date) => Carbon::parse($date)->translatedFormat('d F Y');

        $formatMoney = function ($amount, $currency = 'TRY') {
            $formatted = number_format($amount, 0, ',', '.');

            return match ($currency) {
                'USD' => "$formatted USD",
                'EUR' => "$formatted EUR",
                default => "$formatted TL",
            };
        };

        /*
        |--------------------------------------------------------------------------
        | TRANSLATIONS
        |--------------------------------------------------------------------------
        */

        $t = self::getTranslations($locale);

        /*
        |--------------------------------------------------------------------------
        | DATE RANGE
        |--------------------------------------------------------------------------
        */

        if (!empty($data['starts_at']) && !empty($data['expires_at'])) {
            $start = $formatDate($data['starts_at']);
            $end = $formatDate($data['expires_at']);

            $lines[] = str_replace([':start', ':end'], [$start, $end], $t['date_range']);
        }

        /*
        |--------------------------------------------------------------------------
        | USAGE LIMIT
        |--------------------------------------------------------------------------
        */

        if (!empty($data['usage_limit'])) {
            $lines[] = str_replace(':count', $data['usage_limit'], $t['usage_limit']);
        }

        /*
        |--------------------------------------------------------------------------
        | PER USER
        |--------------------------------------------------------------------------
        */

        if (!empty($data['usage_per_user'])) {
            $lines[] = str_replace(':count', $data['usage_per_user'], $t['per_user']);
        }

        /*
        |--------------------------------------------------------------------------
        | MIN CART
        |--------------------------------------------------------------------------
        */

        if (!empty($data['min_cart_amount'])) {
            $amount = $formatMoney($data['min_cart_amount'], $data['currency'] ?? 'TRY');

            $lines[] = str_replace(':amount', $amount, $t['min_cart']);
        }

        /*
        |--------------------------------------------------------------------------
        | MAX DISCOUNT
        |--------------------------------------------------------------------------
        */

        if (!empty($data['max_discount_amount'])) {
            $amount = $formatMoney($data['max_discount_amount'], $data['currency'] ?? 'TRY');

            $lines[] = str_replace(':amount', $amount, $t['max_discount']);
        }

        /*
        |--------------------------------------------------------------------------
        | DISCOUNT TYPE
        |--------------------------------------------------------------------------
        */

        if ($data['type'] === 'percent') {
            $lines[] = str_replace(':value', $data['value'], $t['percent']);
        } else {
            $amount = $formatMoney($data['value'], $data['currency'] ?? 'TRY');

            $lines[] = str_replace(':amount', $amount, $t['fixed']);
        }

        return implode(' ', $lines);
    }

    public static function generateSingle(array $data, string $locale): string
    {
        Carbon::setLocale($locale);

        $lines = [];

        $formatDate = fn($date) => Carbon::parse($date)->translatedFormat('d F Y');

        $formatMoney = function ($amount, $currency = 'TRY') {
            $formatted = number_format($amount, 0, ',', '.');

            return match ($currency) {
                'USD' => "$formatted USD",
                'EUR' => "$formatted EUR",
                default => "$formatted TL",
            };
        };

        $t = self::getTranslations($locale);

        if (!empty($data['starts_at']) && !empty($data['expires_at'])) {
            $start = $formatDate($data['starts_at']);
            $end = $formatDate($data['expires_at']);

            $lines[] = str_replace([':start', ':end'], [$start, $end], $t['date_range']);
        }

        if (!empty($data['usage_limit'])) {
            $lines[] = str_replace(':count', $data['usage_limit'], $t['usage_limit']);
        }

        if (!empty($data['usage_per_user'])) {
            $lines[] = str_replace(':count', $data['usage_per_user'], $t['per_user']);
        }

        if (!empty($data['min_cart_amount'])) {
            $amount = $formatMoney($data['min_cart_amount'], $data['currency'] ?? 'TRY');
            $lines[] = str_replace(':amount', $amount, $t['min_cart']);
        }

        if (!empty($data['max_discount_amount'])) {
            $amount = $formatMoney($data['max_discount_amount'], $data['currency'] ?? 'TRY');
            $lines[] = str_replace(':amount', $amount, $t['max_discount']);
        }

        if ($data['type'] === 'percent') {
            $lines[] = str_replace(':value', $data['value'], $t['percent']);
        } else {
            $amount = $formatMoney($data['value'], $data['currency'] ?? 'TRY');
            $lines[] = str_replace(':amount', $amount, $t['fixed']);
        }

        return implode(' ', $lines);
    }

    /*
    |--------------------------------------------------------------------------
    | TRANSLATION MAP
    |--------------------------------------------------------------------------
    */

    private static function getTranslations(string $locale): array
    {
        return [

            'tr' => [
                'date_range' => ':start - :end tarihleri arasında geçerlidir.',
                'usage_limit' => 'Toplam :count kullanım ile sınırlıdır.',
                'per_user' => 'Her kullanıcı en fazla :count kez kullanabilir.',
                'min_cart' => 'Minimum sepet tutarı :amount olmalıdır.',
                'max_discount' => 'Maksimum :amount indirim uygulanır.',
                'percent' => '%:value indirim sağlar.',
                'fixed' => ':amount indirim uygulanır.',
            ],

            'en' => [
                'date_range' => 'Valid between :start - :end.',
                'usage_limit' => 'Total usage limit: :count.',
                'per_user' => 'Each user can use it :count times.',
                'min_cart' => 'Minimum cart amount: :amount.',
                'max_discount' => 'Maximum discount: :amount.',
                'percent' => ':value% discount will be applied.',
                'fixed' => ':amount discount will be applied.',
            ],

            'de' => [
                'date_range' => 'Gültig zwischen :start - :end.',
                'usage_limit' => 'Gesamtnutzungslimit: :count.',
                'per_user' => 'Jeder Benutzer kann es :count Mal verwenden.',
                'min_cart' => 'Mindestbestellwert: :amount.',
                'max_discount' => 'Maximaler Rabatt: :amount.',
                'percent' => ':value% Rabatt wird angewendet.',
                'fixed' => ':amount Rabatt wird angewendet.',
            ],

            'fr' => [
                'date_range' => 'Valable entre :start - :end.',
                'usage_limit' => 'Limite totale d’utilisation : :count.',
                'per_user' => 'Chaque utilisateur peut l’utiliser :count fois.',
                'min_cart' => 'Montant minimum du panier : :amount.',
                'max_discount' => 'Remise maximale : :amount.',
                'percent' => 'Remise de :value% appliquée.',
                'fixed' => 'Remise de :amount appliquée.',
            ],

            'es' => [
                'date_range' => 'Válido entre :start - :end.',
                'usage_limit' => 'Límite total de uso: :count.',
                'per_user' => 'Cada usuario puede usarlo :count veces.',
                'min_cart' => 'Importe mínimo del carrito: :amount.',
                'max_discount' => 'Descuento máximo: :amount.',
                'percent' => 'Se aplicará un descuento de :value%.',
                'fixed' => 'Se aplicará un descuento de :amount.',
            ],

            'it' => [
                'date_range' => 'Valido tra :start - :end.',
                'usage_limit' => 'Limite totale di utilizzo: :count.',
                'per_user' => 'Ogni utente può usarlo :count volte.',
                'min_cart' => 'Importo minimo del carrello: :amount.',
                'max_discount' => 'Sconto massimo: :amount.',
                'percent' => 'Sconto del :value% applicato.',
                'fixed' => 'Sconto di :amount applicato.',
            ],

            'pl' => [
                'date_range' => 'Ważny od :start do :end.',
                'usage_limit' => 'Limit użycia: :count.',
                'per_user' => 'Każdy użytkownik może użyć :count razy.',
                'min_cart' => 'Minimalna wartość koszyka: :amount.',
                'max_discount' => 'Maksymalna zniżka: :amount.',
                'percent' => 'Zniżka :value% zostanie zastosowana.',
                'fixed' => 'Zniżka :amount zostanie zastosowana.',
            ],

            'ru' => [
                'date_range' => 'Действует с :start по :end.',
                'usage_limit' => 'Общий лимит использования: :count.',
                'per_user' => 'Каждый пользователь может использовать :count раз.',
                'min_cart' => 'Минимальная сумма заказа: :amount.',
                'max_discount' => 'Максимальная скидка: :amount.',
                'percent' => 'Скидка :value% будет применена.',
                'fixed' => 'Скидка :amount будет применена.',
            ],

            'ar' => [
                'date_range' => 'صالح بين :start و :end.',
                'usage_limit' => 'إجمالي الاستخدام: :count.',
                'per_user' => 'يمكن لكل مستخدم استخدامه :count مرات.',
                'min_cart' => 'الحد الأدنى لقيمة السلة: :amount.',
                'max_discount' => 'أقصى خصم: :amount.',
                'percent' => 'سيتم تطبيق خصم :value%.',
                'fixed' => 'سيتم تطبيق خصم :amount.',
            ],

        ][$locale] ?? self::getTranslations('en');
    }

    public static function generateAll(array $data): array
    {
        $locales = ['tr', 'en', 'de', 'fr', 'es', 'it', 'pl', 'ru', 'ar'];

        $result = [];

        foreach ($locales as $locale) {
            $result[$locale] = self::generateSingle($data, $locale);
        }

        return $result;
    }
}
