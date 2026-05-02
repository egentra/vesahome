<?php

namespace App\Http\Middleware;

use App\Support\CommerceCurrency;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;

class LocaleDetectMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $cfg = Config::get('locales');
        $supported = $cfg['supported'] ?? ['en'];
        $fallback = $cfg['fallback'] ?? 'en';
        $map = $cfg['country_to_locale'] ?? [];

        $first = $request->segment(1);

        /**
         * 1️⃣ Eğer URL locale prefix'i içermiyorsa (örnek: /product-details/...),
         * kullanıcıyı uygun locale ile yönlendir.
         */
        if (!$first || !in_array($first, $supported)) {
            $detected = Session::get('locale')
                ?? $request->cookie('locale')
                ?? $request->getPreferredLanguage($supported)
                ?? $fallback;

            // URL’nin başına locale ekle
            $newUrl = '/' . $detected . $request->getRequestUri();

            return redirect($newUrl);
        }

        /**
         * 2️⃣ Prefix varsa, onu aktif locale olarak ayarla.
         */
        App::setLocale($first);
        Session::put('locale', $first);
        Cookie::queue('locale', $first, 60 * 24 * 30);

        /**
         * 3️⃣ Geliştirme ortamı IP kontrolü (localhost)
         */
        $clientIp = $request->getClientIp() ?: $request->server->get('REMOTE_ADDR') ?: $request->ip();
        $localIps = ['127.0.0.1', '::1', 'localhost'];

        if (in_array($clientIp, $localIps, true)) {
            // 💡 URL zaten locale içeriyor, o locale'i koru
            App::setLocale($first);
            Session::put('locale', $first);
            Cookie::queue('locale', $first, 60 * 24 * 30);
            Session::put('currency', CommerceCurrency::forRequest($request, App::getLocale(), null));
            URL::defaults(['locale' => $first]);
            return $next($request);
        }

        /**
         * 4️⃣ GeoIP tespiti (production ortamı için)
         */
        $detected = null;
        $geo = null;
        try {
            $geo = geoip($clientIp);
        } catch (\Throwable $e) {
            $geo = null;
        }

        if ($geo && isset($geo->iso_code)) {
            $cc = strtoupper($geo->iso_code);

            if ($cc === 'CH') {
                // İsviçre özel: de|fr|it tercihine göre
                $preferredCH = $request->getPreferredLanguage(['de', 'fr', 'it']);
                if ($preferredCH && in_array($preferredCH, $supported)) {
                    $detected = $preferredCH;
                }
            } else {
                $detected = $map[$cc] ?? null;
            }
        }

        /**
         * 5️⃣ Eğer GeoIP sonuç vermediyse, tarayıcı diliyle fallback uygula.
         */
        if (!$detected) {
            $preferred = $request->getPreferredLanguage($supported);
            $detected = $preferred && in_array($preferred, $supported)
                ? $preferred
                : $fallback;
        }

        /**
         * 6️⃣ Locale’i uygula, session + cookie kaydet
         */
        App::setLocale($detected ?: $fallback);
        Session::put('locale', $detected);
        Cookie::queue('locale', $detected, 60 * 24 * 30);
        URL::defaults(['locale' => $detected]);

        $geoIso = ($geo && isset($geo->iso_code)) ? (string) $geo->iso_code : null;
        Session::put('currency', CommerceCurrency::forRequest($request, App::getLocale(), $geoIso));

        return $next($request);
    }
}
