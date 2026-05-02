<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class CommerceCurrency
{
    public static function forRequest(Request $request, string $activeLocale, ?string $geoIso): string
    {
        $geoIso = $geoIso ? strtoupper($geoIso) : null;

        if ($geoIso === 'TR') {
            return 'TRY';
        }

        if ($geoIso && in_array($geoIso, config('commerce.countries_usd_pricing', []), true)) {
            return 'USD';
        }

        if ($geoIso && in_array($geoIso, config('commerce.countries_eur_pricing', []), true)) {
            return 'EUR';
        }

        return self::fromLocale($activeLocale);
    }

    public static function fromLocale(?string $locale): string
    {
        $locale = $locale ? strtolower($locale) : 'en';

        if ($locale === 'tr') {
            return 'TRY';
        }

        if (in_array($locale, config('commerce.locales_eur', []), true)) {
            return 'EUR';
        }

        return 'USD';
    }

    public static function current(): string
    {
        $s = Session::get('currency');
        if (is_string($s) && $s !== '') {
            return strtoupper($s);
        }

        return self::fromLocale(App::getLocale());
    }
}
