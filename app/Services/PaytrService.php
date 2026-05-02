<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class PaytrService
{
    public function getBinDetail(string $binNumber): array
    {
        $merchantId = (string) config('paytr.merchant_id');
        $merchantKey = (string) config('paytr.merchant_key');
        $merchantSalt = (string) config('paytr.merchant_salt');

        $bin = preg_replace('/\D/', '', $binNumber) ?? '';
        $bin = mb_substr($bin, 0, 8);

        if (mb_strlen($bin) < 6) {
            throw new RuntimeException('BIN number must be at least 6 digits.');
        }

        $hashStr = $bin . $merchantId . $merchantSalt;
        $token = base64_encode(hash_hmac('sha256', $hashStr, $merchantKey, true));

        $response = Http::asForm()
            ->timeout(20)
            ->post('https://www.paytr.com/odeme/api/bin-detail', [
                'merchant_id' => $merchantId,
                'bin_number' => $bin,
                'paytr_token' => $token,
            ]);

        if (!$response->ok()) {
            throw new RuntimeException('PAYTR BIN detail request failed with HTTP ' . $response->status());
        }

        $json = $response->json();
        if (!is_array($json)) {
            throw new RuntimeException('PAYTR BIN detail response is not valid JSON.');
        }

        return $json;
    }

    public function createDirectPaymentData(Order $order, string $userIp, ?string $locale = null): array
    {
        $merchantId = (string) config('paytr.merchant_id');
        $merchantKey = (string) config('paytr.merchant_key');
        $merchantSalt = (string) config('paytr.merchant_salt');

        if ($merchantId === '' || $merchantKey === '' || $merchantSalt === '') {
            throw new RuntimeException('PAYTR credentials are missing.');
        }

        $order->loadMissing('items');

        $resolvedLocale = $locale ?? app()->getLocale();
        $resolvedUserIp = $this->resolveUserIpForPaytr($userIp);
        $paytrLang = $this->resolvePaytrLang($resolvedLocale);
        $paytrCurrency = $this->resolvePaytrCurrency((string) $order->currency);
        $paymentAmount = $this->resolvePaymentAmount($order);
        $merchantOid = $this->buildMerchantOid((string) $order->order_number);
        $installmentCount = 0;
        $configuredTestMode = (int) config('paytr.test_mode', 0);
        $testMode = app()->environment('production') ? 0 : $configuredTestMode;
        $non3d = (int) config('paytr.non_3d', 0);

        $hashStr = $merchantId
            . $resolvedUserIp
            . $merchantOid
            . (string) $order->billing_email
            . $paymentAmount
            . 'card'
            . $installmentCount
            . $paytrCurrency
            . $testMode
            . $non3d;

        $paytrToken = base64_encode(
            hash_hmac('sha256', $hashStr . $merchantSalt, $merchantKey, true)
        );

        $okUrl = $this->appendQuery((string) config('paytr.merchant_ok_url'), [
            'order_number' => (string) $order->order_number,
            'locale' => $resolvedLocale,
        ]);

        $failUrl = $this->appendQuery((string) config('paytr.merchant_fail_url'), [
            'order_number' => (string) $order->order_number,
            'locale' => $resolvedLocale,
        ]);

        $fields = [
            'merchant_id' => $merchantId,
            'paytr_token' => $paytrToken,
            'user_ip' => $resolvedUserIp,
            'merchant_oid' => $merchantOid,
            'email' => (string) $order->billing_email,
            'payment_type' => 'card',
            'payment_amount' => (string) $paymentAmount,
            'installment_count' => (string) $installmentCount,
            'currency' => $paytrCurrency,
            'test_mode' => (string) $testMode,
            'non_3d' => (string) $non3d,
            'merchant_ok_url' => $okUrl,
            'merchant_fail_url' => $failUrl,
            'user_name' => mb_substr((string) $order->billing_name, 0, 60),
            'user_address' => mb_substr(trim((string) $order->billing_address . ' ' . (string) $order->billing_city), 0, 400),
            'user_phone' => mb_substr((string) $order->billing_phone, 0, 20),
            'user_basket' => $this->buildDirectBasket($order),
            'debug_on' => (string) ((int) config('paytr.debug_on', 0)),
            'client_lang' => $paytrLang,
            // Yeni panel validasyonları için birlikte gönderiyoruz.
            'lang' => $paytrLang,
            'no_installment' => (string) ((int) config('paytr.no_installment', 0)),
            'max_installment' => (string) ((int) config('paytr.max_installment', 0)),
            'non3d_test_failed' => (string) ($testMode === 1 ? (int) config('paytr.non3d_test_failed', 0) : 0),
            'card_type' => '',
        ];

        return [
            'endpoint' => (string) config('paytr.direct_api_url', 'https://www.paytr.com/odeme'),
            'merchant_oid' => $merchantOid,
            'amount_minor' => $paymentAmount,
            'currency' => $paytrCurrency,
            'lang' => $paytrLang,
            'fields' => $fields,
        ];
    }

    public function createIframeToken(Order $order, string $userIp, ?string $locale = null): array
    {
        $merchantId = (string) config('paytr.merchant_id');
        $merchantKey = (string) config('paytr.merchant_key');
        $merchantSalt = (string) config('paytr.merchant_salt');

        if ($merchantId === '' || $merchantKey === '' || $merchantSalt === '') {
            throw new RuntimeException('PAYTR credentials are missing.');
        }

        $paytrCurrency = $this->resolvePaytrCurrency((string) $order->currency);
        $paytrLang = $this->resolvePaytrLang($locale ?? app()->getLocale());

        $paymentAmount = $this->resolvePaymentAmount($order);
        $userBasket = $this->buildUserBasket($order);
        $merchantOid = $this->buildMerchantOid((string) $order->order_number);

        $okUrl = $this->appendQuery((string) config('paytr.merchant_ok_url'), [
            'order_number' => (string) $order->order_number,
            'locale' => $locale ?? app()->getLocale(),
        ]);

        $failUrl = $this->appendQuery((string) config('paytr.merchant_fail_url'), [
            'order_number' => (string) $order->order_number,
            'locale' => $locale ?? app()->getLocale(),
        ]);

        $noInstallment = (int) config('paytr.no_installment', 0);
        $maxInstallment = (int) config('paytr.max_installment', 0);
        $testMode = (int) config('paytr.test_mode', 0);
        $timeoutLimit = (int) config('paytr.timeout_limit', 30);
        $debugOn = (int) config('paytr.debug_on', 0);

        $hashStr = $merchantId
            . $userIp
            . $merchantOid
            . (string) $order->billing_email
            . $paymentAmount
            . $userBasket
            . $noInstallment
            . $maxInstallment
            . $paytrCurrency
            . $testMode;

        $paytrToken = base64_encode(
            hash_hmac('sha256', $hashStr . $merchantSalt, $merchantKey, true)
        );

        $payload = [
            'merchant_id' => $merchantId,
            'user_ip' => $userIp,
            'merchant_oid' => $merchantOid,
            'email' => (string) $order->billing_email,
            'payment_amount' => $paymentAmount,
            'paytr_token' => $paytrToken,
            'user_basket' => $userBasket,
            'debug_on' => $debugOn,
            'no_installment' => $noInstallment,
            'max_installment' => $maxInstallment,
            'user_name' => (string) $order->billing_name,
            'user_address' => trim(((string) $order->billing_address . ' ' . (string) $order->billing_city)),
            'user_phone' => (string) $order->billing_phone,
            'merchant_ok_url' => $okUrl,
            'merchant_fail_url' => $failUrl,
            'timeout_limit' => $timeoutLimit,
            'currency' => $paytrCurrency,
            'test_mode' => $testMode,
            'lang' => $paytrLang,
        ];

        $response = Http::asForm()
            ->timeout(20)
            ->post((string) config('paytr.token_api_url'), $payload);

        if (!$response->ok()) {
            throw new RuntimeException('PAYTR token request failed with HTTP ' . $response->status());
        }

        $json = $response->json();
        if (!is_array($json)) {
            throw new RuntimeException('PAYTR token response is not valid JSON.');
        }

        if (($json['status'] ?? null) !== 'success' || empty($json['token'])) {
            $reason = (string) ($json['reason'] ?? 'unknown_error');
            throw new RuntimeException('PAYTR token failed: ' . $reason);
        }

        $token = (string) $json['token'];
        $iframeUrl = rtrim((string) config('paytr.iframe_base_url'), '/') . '/' . $token;

        return [
            'token' => $token,
            'iframe_url' => $iframeUrl,
            'currency' => $paytrCurrency,
            'lang' => $paytrLang,
            'amount' => $paymentAmount,
        ];
    }

    public function verifyCallbackHash(array $callbackData): bool
    {
        $merchantKey = (string) config('paytr.merchant_key');
        $merchantSalt = (string) config('paytr.merchant_salt');

        $merchantOid = (string) ($callbackData['merchant_oid'] ?? '');
        $status = (string) ($callbackData['status'] ?? '');
        $totalAmount = (string) ($callbackData['total_amount'] ?? '');
        $remoteHash = (string) ($callbackData['hash'] ?? '');

        if ($merchantOid === '' || $status === '' || $totalAmount === '' || $remoteHash === '') {
            return false;
        }

        $hashStr = $merchantOid . $merchantSalt . $status . $totalAmount;
        $localHash = base64_encode(hash_hmac('sha256', $hashStr, $merchantKey, true));

        return hash_equals($localHash, $remoteHash);
    }

    private function resolvePaymentAmount(Order $order): int
    {
        $grandTotal = (float) ($order->grand_total ?? 0);

        if ($grandTotal <= 0) {
            throw new RuntimeException('Order total must be greater than zero.');
        }

        return (int) round($grandTotal * 100);
    }

    private function resolvePaytrCurrency(string $orderCurrency): string
    {
        $currency = strtoupper(trim($orderCurrency));
        $map = (array) config('paytr.currency_map', []);

        if (isset($map[$currency])) {
            return (string) $map[$currency];
        }

        return (string) config('paytr.default_currency', 'TL');
    }

    private function resolvePaytrLang(string $locale): string
    {
        $langMap = (array) config('paytr.lang_map', []);

        return (string) ($langMap[$locale] ?? config('paytr.lang_fallback', 'tr'));
    }

    private function buildUserBasket(Order $order): string
    {
        $basket = [];

        foreach ($order->items as $item) {
            $name = (string) ($item->name_translated ?? $item->product_name ?? 'Product');
            $qty = max(1, (int) ($item->quantity ?? 1));
            $unitPrice = $this->resolveItemUnitPrice($item, (string) $order->currency);

            $basket[] = [
                mb_substr($name, 0, 120),
                number_format($unitPrice, 2, '.', ''),
                $qty,
            ];
        }

        if (empty($basket)) {
            throw new RuntimeException('Order has no items for PAYTR basket.');
        }

        return base64_encode(json_encode($basket, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    private function buildDirectBasket(Order $order): string
    {
        $basket = [];

        foreach ($order->items as $item) {
            $name = (string) ($item->name_translated ?? $item->product_name ?? 'Product');
            $qty = max(1, (int) ($item->quantity ?? 1));
            $unitPrice = $this->resolveItemUnitPrice($item, (string) $order->currency);

            $basket[] = [
                mb_substr($name, 0, 120),
                number_format($unitPrice, 2, '.', ''),
                $qty,
            ];
        }

        if (empty($basket)) {
            throw new RuntimeException('Order has no items for PAYTR basket.');
        }

        return htmlentities(json_encode($basket, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    private function resolveUserIpForPaytr(string $userIp): string
    {
        $cleanIp = trim(explode(',', $userIp)[0] ?? $userIp);

        $isPublic = filter_var(
            $cleanIp,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
        ) !== false;

        if ($isPublic) {
            return $cleanIp;
        }

        $overrideIp = trim((string) config('paytr.user_ip_override', ''));
        if ($overrideIp !== '') {
            return $overrideIp;
        }

        try {
            $externalIp = trim((string) Http::timeout(3)->get('https://api.ipify.org')->body());
            if ($externalIp !== '' && filter_var($externalIp, FILTER_VALIDATE_IP)) {
                return $externalIp;
            }
        } catch (\Throwable) {
            // Fallback below.
        }

        return $cleanIp !== '' ? $cleanIp : '127.0.0.1';
    }

    private function resolveItemUnitPrice($item, string $currency): float
    {
        $cur = strtoupper($currency);

        return match ($cur) {
            'TRY' => (float) ($item->unit_price_try ?? 0),
            'USD' => (float) ($item->unit_price_usd ?? 0),
            'EUR' => (float) ($item->unit_price_eur ?? 0),
            default => (float) ($item->unit_price_try ?? 0),
        };
    }

    private function appendQuery(string $url, array $params): string
    {
        if ($url === '') {
            return '';
        }

        $separator = str_contains($url, '?') ? '&' : '?';
        return $url . $separator . http_build_query($params);
    }

    private function buildMerchantOid(string $orderNumber): string
    {
        $normalized = preg_replace('/[^A-Za-z0-9]/', '', $orderNumber) ?? '';

        if ($normalized === '') {
            $normalized = 'ORD' . time();
        }

        return mb_substr($normalized, 0, 64);
    }
}

