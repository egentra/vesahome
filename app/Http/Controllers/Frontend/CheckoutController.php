<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Models\Coupon;
use App\Services\PaytrService;
use App\Models\PaymentAttempt;

use App\Models\Order;
use App\Models\OrderItem;

use App\Models\Frontend\Cart\Cart;

class CheckoutController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | CHECKOUT SAYFASI
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $cartKey = $request->cookie('cart_key');

        if (!$cartKey) {
            return redirect()->route('cart.page')->with('error', 'Sepet boş.');
        }

        Log::info('CHECKOUT ENTRY', [
            'cart_key' => $cartKey,
            'coupon' => session('coupon')
        ]);

        /*
    |--------------------------------------------------------------------------
    | CART ITEMS (🔥 TEK DOĞRU SİSTEM)
    |--------------------------------------------------------------------------
    */

        $cartItems = Cart::with(['product', 'productDetail', 'size'])
            ->where('cart_key', $cartKey)
            ->where('status', 'active')
            ->get();

        Log::info('CHECKOUT CART COUNT', [
            'count' => $cartItems->count()
        ]);

        if ($cartItems->isEmpty()) {
            session()->forget('coupon');
            return redirect()->route('cart.page')->with('error', 'Sepet boş.');
        }

        /*
    |--------------------------------------------------------------------------
    | TOTALS
    |--------------------------------------------------------------------------
    */

        $subtotal = $cartItems->sum('total_price');
        $totalQuantity = $cartItems->sum('quantity');
        $currency = strtoupper($cartItems->first()->currency ?? 'TRY');

        /*
    |--------------------------------------------------------------------------
    | COUPON CONTROL
    |--------------------------------------------------------------------------
    */

        $coupon = session('coupon');
        $discountTotal = 0;

        if ($coupon && isset($coupon['coupon_id'])) {

            try {

                $couponModel = Coupon::find($coupon['coupon_id']);

                if (!$couponModel || !$couponModel->isValid()) {
                    session()->forget('coupon');
                } else {
                    $discountTotal = $coupon['discount'] ?? 0;
                }
            } catch (\Exception $e) {
                session()->forget('coupon');
            }
        }

        $discountTotal = min($discountTotal, $subtotal);

        /*
    |--------------------------------------------------------------------------
    | TOTAL CALC
    |--------------------------------------------------------------------------
    */

        $shippingTotal = 0;
        $taxTotal = 0;

        $grandTotal = ($subtotal + $shippingTotal + $taxTotal) - $discountTotal;

        return view('frontend.checkout.index', compact(
            'cartItems',
            'subtotal',
            'totalQuantity',
            'currency',
            'discountTotal',
            'taxTotal',
            'shippingTotal',
            'grandTotal'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | CHECKOUT SUBMIT (EN KRİTİK KISIM)
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $userId = Auth::id();
        $deviceId = session('device_id');

        $cartKey = $request->cookie('cart_key');

        if (!$cartKey) {
            return redirect()->route('cart.page')->with('error', 'Sepet boş.');
        }

        $cartItems = Cart::with(['product', 'productDetail', 'size'])
            ->where('cart_key', $cartKey)
            ->where('status', 'active')
            ->get();

        if ($cartItems->isEmpty()) {
            session()->forget('coupon');

            return redirect()->route('cart.page')->with('error', 'Sepet boş.');
        }

        $validator = Validator::make(
            $request->all(),
            [
                'billing_name' => ['required', 'string', 'max:150'],
                'billing_email' => ['required', 'email', 'max:190'],
                'billing_phone' => ['required', 'string', 'max:40'],
                'billing_country' => ['required', 'string', 'max:80'],
                'billing_city' => ['required', 'string', 'max:100'],
                'billing_zip' => ['required', 'string', 'max:30'],
                'billing_address' => ['required', 'string', 'max:255'],
                'payment_method' => ['required', 'string', 'in:credit_card'],
                'shipping_type' => ['required', 'string', 'in:free,fast'],
                'terms' => ['accepted'],
                'notes' => ['nullable', 'string', 'max:2000'],
            ],
            [
                'required' => ':attribute alanı zorunludur.',
                'email' => 'Lütfen geçerli bir e-posta adresi girin.',
                'max' => ':attribute alanı en fazla :max karakter olabilir.',
                'payment_method.in' => 'Geçersiz ödeme yöntemi seçildi.',
                'shipping_type.in' => 'Geçersiz kargo türü seçildi.',
                'terms.accepted' => 'Siparişi tamamlamak için şartlar ve koşulları kabul etmelisiniz.',
            ],
            [
                'billing_name' => 'Ad Soyad',
                'billing_email' => 'E-posta',
                'billing_phone' => 'Telefon',
                'billing_country' => 'Ülke',
                'billing_city' => 'Şehir',
                'billing_zip' => 'Posta Kodu',
                'billing_address' => 'Adres',
                'payment_method' => 'Ödeme yöntemi',
                'shipping_type' => 'Kargo türü',
                'terms' => 'Şartlar ve Koşullar',
                'notes' => 'Sipariş notu',
            ]
        );

        if ($validator->fails()) {
            return back()
                ->withInput()
                ->withErrors($validator)
                ->with('error', $validator->errors()->first());
        }

        $validated = $validator->validated();

        DB::beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | TOTAL HESAPLAMA (index ile aynı mantık + kargo)
            |--------------------------------------------------------------------------
            */

            $subtotal = $cartItems->sum('total_price');
            $currency = strtoupper($cartItems->first()->currency ?? 'TRY');

            $couponSession = session('coupon');
            $discount = 0;

            if ($couponSession && isset($couponSession['coupon_id'])) {
                try {
                    $couponModel = Coupon::find($couponSession['coupon_id']);

                    if (!$couponModel || !$couponModel->isValid()) {
                        session()->forget('coupon');
                    } else {
                        $discount = $couponSession['discount'] ?? 0;
                    }
                } catch (\Exception $e) {
                    session()->forget('coupon');
                }
            }

            $discount = min($discount, $subtotal);

            $locale = app()->getLocale();
            $fastShippingPrice = 39;

            $shipping = 0;
            if ($locale !== 'tr' && $validated['shipping_type'] === 'fast') {
                $shipping = $fastShippingPrice;
            }

            $grandTotal = max($subtotal - $discount + $shipping, 0);

            $paymentMethod = $validated['payment_method'];

            /*
            |--------------------------------------------------------------------------
            | ORDER CREATE
            |--------------------------------------------------------------------------
            */

            $order = Order::create([
                'user_id' => $userId,
                // PAYTR callback sonrası sepet temizliği için cart_key saklıyoruz.
                'session_id' => $cartKey,

                'order_number' => 'ORD-' . strtoupper(Str::random(10)),

                'subtotal' => $subtotal,
                'discount_total' => $discount,
                'shipping_total' => $shipping,
                'grand_total' => $grandTotal,

                'currency' => $currency,

                'coupon_code' => $discount > 0 ? ($couponSession['code'] ?? null) : null,
                'coupon_discount' => $discount > 0 ? $discount : null,

                'billing_name' => $validated['billing_name'],
                'billing_email' => $validated['billing_email'],
                'billing_phone' => $validated['billing_phone'],
                'billing_country' => $validated['billing_country'],
                'billing_city' => $validated['billing_city'],
                'billing_address' => $validated['billing_address'],
                'billing_zip' => $validated['billing_zip'],

                'payment_method' => $paymentMethod,
                'payment_status' => 'pending',

                'status' => 'pending',
                'order_locale' => $locale,

                'notes' => $validated['notes'] ?? null,

                'ip_address' => $request->ip(),
            ]);

            /*
            |--------------------------------------------------------------------------
            | ORDER ITEMS CREATE
            |--------------------------------------------------------------------------
            */

            foreach ($cartItems as $item) {

                $product = $item->product;
                $detail  = $item->productDetail;
                $size    = $item->size;
                $itemCurrency = strtoupper((string) ($item->currency ?? $currency));
                $lineTotal = (float) ($item->total_price ?? 0);

                OrderItem::create([
                    'order_id' => $order->id,

                    'product_id' => $product?->id,
                    'product_detail_id' => $detail?->id,
                    'product_size_id' => $size?->id,

                    // SNAPSHOT
                    'product_name' => $product?->name,
                    'product_slug' => $product?->slug,
                    'product_image' => $detail?->image_url,
                    'sku' => $detail?->sku,

                    // SIZE
                    'size_label' => $size?->display_label,
                    'is_custom_size' => $item->is_custom_size,
                    'custom_width_cm' => $item->custom_width_cm,
                    'custom_length_cm' => $item->custom_length_cm,
                    'calculated_square_meter' => $item->calculated_square_meter,

                    // FİYAT SNAPSHOT
                    'unit_price_try' => $detail?->price_try,
                    'unit_price_usd' => $detail?->price_usd,
                    'unit_price_eur' => $detail?->price_eur,

                    'total_price_try' => $item->total_price_try ?? ($itemCurrency === 'TRY' ? $lineTotal : null),
                    'total_price_usd' => $item->total_price_usd ?? ($itemCurrency === 'USD' ? $lineTotal : null),
                    'total_price_eur' => $item->total_price_eur ?? ($itemCurrency === 'EUR' ? $lineTotal : null),

                    'currency' => $itemCurrency,

                    'quantity' => $item->quantity,
                ]);
            }

            DB::commit();

            return redirect()->route('checkout.paytr', [
                'locale' => app()->getLocale(),
                'order_number' => $order->order_number,
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with('error', 'Sipariş oluşturulamadı: ' . $e->getMessage());
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SUCCESS PAGE
    |--------------------------------------------------------------------------
    */
    public function success($locale, $order_number)
    {
        $orderNumber = trim(urldecode((string) $order_number));

        $order = Order::with('items')
            ->where('order_number', $orderNumber)
            ->first();

        if (!$order) {
            $order = Order::with('items')
                ->whereRaw('LOWER(order_number) = ?', [strtolower($orderNumber)])
                ->first();
        }

        if (!$order && is_numeric($orderNumber)) {
            $order = Order::with('items')->find((int) $orderNumber);
        }

        if (!$order) {
            Log::warning('CHECKOUT SUCCESS ORDER NOT FOUND', [
                'param' => $order_number,
                'normalized' => $orderNumber,
            ]);

            abort(404);
        }

        return view('frontend.checkout.success', compact('order'));
    }

    public function paytr($locale, $order_number, Request $request, PaytrService $paytrService)
    {
        $orderNumber = trim(urldecode((string) $order_number));

        $order = Order::with('items')
            ->where('order_number', $orderNumber)
            ->first();

        if (!$order) {
            abort(404);
        }

        // Ödeme zaten tamamlandıysa tekrar iframe göstermeyelim.
        if ($order->payment_status === 'paid') {
            return redirect()->route('checkout.success', [
                'locale' => $locale,
                'order_number' => $order->order_number,
            ]);
        }

        try {
            $paytr = $paytrService->createDirectPaymentData(
                $order,
                (string) $request->ip(),
                (string) $locale
            );

            PaymentAttempt::updateOrCreate(
                ['merchant_oid' => (string) $paytr['merchant_oid']],
                [
                    'order_id' => $order->id,
                    'provider' => 'paytr',
                    'status' => 'form_ready',
                    'amount_minor' => (int) ($paytr['amount_minor'] ?? 0),
                    'currency' => (string) ($paytr['currency'] ?? ''),
                    'locale' => (string) $locale,
                    'test_mode' => (bool) config('paytr.test_mode', false),
                    'request_payload' => json_encode(
                        $paytr['fields'] ?? [],
                        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                    ),
                    'response_payload' => null,
                ]
            );
        } catch (\Throwable $e) {
            Log::error('PAYTR DIRECT FORM CREATE FAILED', [
                'order_number' => $order->order_number,
                'message' => $e->getMessage(),
            ]);

            return redirect()->route('checkout.index', ['locale' => $locale])
                ->with('error', 'Odeme formu olusturulamadi. Lutfen tekrar deneyin.');
        }

        return view('frontend.checkout.paytr', [
            'order' => $order,
            'paytr' => $paytr,
        ]);
    }

    public function paytrCallback(Request $request, PaytrService $paytrService)
    {
        $payload = $request->all();
        Log::info('PAYTR CALLBACK RECEIVED', [
            'merchant_oid' => $payload['merchant_oid'] ?? null,
            'status' => $payload['status'] ?? null,
        ]);

        if (!$paytrService->verifyCallbackHash($payload)) {
            Log::warning('PAYTR CALLBACK HASH FAILED', [
                'merchant_oid' => $payload['merchant_oid'] ?? null,
            ]);
            return response('PAYTR notification failed: bad hash', 400);
        }

        $merchantOid = (string) ($payload['merchant_oid'] ?? '');
        $status = (string) ($payload['status'] ?? '');
        $failedReasonCode = (string) ($payload['failed_reason_code'] ?? '');
        $failedReasonMsg = (string) ($payload['failed_reason_msg'] ?? '');
        $totalAmountRaw = (string) ($payload['total_amount'] ?? '');

        $order = Order::where('order_number', $merchantOid)->first();
        if (!$order) {
            $normalizedOid = preg_replace('/[^A-Za-z0-9]/', '', $merchantOid) ?? '';
            if ($normalizedOid !== '') {
                $order = Order::whereRaw(
                    'LOWER(REPLACE(order_number, "-", "")) = ?',
                    [strtolower($normalizedOid)]
                )->first();
            }
        }

        if (!$order) {
            Log::warning('PAYTR CALLBACK ORDER NOT FOUND', [
                'merchant_oid' => $merchantOid,
            ]);
            return response('OK');
        }

        $attempt = PaymentAttempt::where('merchant_oid', $merchantOid)->first();
        if (!$attempt) {
            $attempt = PaymentAttempt::create([
                'order_id' => $order->id,
                'provider' => 'paytr',
                'merchant_oid' => $merchantOid,
                'status' => 'callback_received',
                'amount_minor' => (int) round(((float) $order->grand_total) * 100),
                'currency' => (string) $order->currency,
                'locale' => app()->getLocale(),
                'test_mode' => (bool) config('paytr.test_mode', false),
                'callback_payload' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            ]);
        }

        $expectedTotalAmount = (int) round(((float) $order->grand_total) * 100);
        if ($totalAmountRaw !== '' && (int) $totalAmountRaw !== $expectedTotalAmount) {
            Log::warning('PAYTR CALLBACK TOTAL AMOUNT MISMATCH', [
                'order_number' => $order->order_number,
                'merchant_oid' => $merchantOid,
                'expected' => $expectedTotalAmount,
                'incoming' => (int) $totalAmountRaw,
            ]);
        }

        // Idempotent davranış: ödeme zaten işlendi ise tekrar işlem yapma.
        if ($order->payment_status === 'paid' && $order->status === 'completed') {
            return response('OK');
        }

        if ($status === 'success') {
            $order->update([
                'payment_status' => 'paid',
                'status' => 'completed',
            ]);

            // Ödeme onayından sonra sepeti temizle.
            $cartKey = (string) ($order->session_id ?? '');
            if ($cartKey !== '') {
                Cart::query()
                    ->where('cart_key', $cartKey)
                    ->where('status', 'active')
                    ->delete();
            }

            $attempt->update([
                'status' => 'paid',
                'callback_payload' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'failed_reason_code' => null,
                'failed_reason_msg' => null,
                'paid_at' => now(),
                'failed_at' => null,
            ]);

            session()->forget('coupon');
        } else {
            $order->update([
                'payment_status' => 'failed',
                'status' => 'failed',
            ]);

            $attempt->update([
                'status' => 'failed',
                'callback_payload' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'failed_reason_code' => $failedReasonCode !== '' ? $failedReasonCode : null,
                'failed_reason_msg' => $failedReasonMsg !== '' ? $failedReasonMsg : null,
                'failed_at' => now(),
            ]);
        }

        return response('OK');
    }

    public function paytrOk(Request $request)
    {
        $locale = (string) ($request->query('locale') ?? config('app.fallback_locale', 'tr'));
        $orderNumber = trim((string) ($request->query('order_number') ?? ''));

        if ($orderNumber !== '') {
            $order = Order::where('order_number', $orderNumber)->first();
            if ($order && $order->payment_status !== 'paid') {
                return redirect()->route('checkout.index', ['locale' => $locale])->with(
                    'error',
                    'Odeme sonucunuz henuz dogrulanmadi. Bildirim URL ayarini kontrol edin veya birkac saniye sonra tekrar deneyin.'
                );
            }

            return redirect()->route('checkout.success', [
                'locale' => $locale,
                'order_number' => $orderNumber,
            ]);
        }

        return redirect(url($locale . '/order-tracking'));
    }

    public function paytrFail(Request $request)
    {
        $locale = (string) ($request->query('locale') ?? config('app.fallback_locale', 'tr'));
        $orderNumber = trim((string) ($request->query('order_number') ?? ''));

        if ($orderNumber !== '') {
            return redirect(url($locale . '/order-tracking'))
                ->with('error', 'Odeme tamamlanamadi. Siparisinizi takip ekranindan kontrol edebilirsiniz.');
        }

        return redirect(url($locale . '/payment-failure'));
    }

    public function paytrBinDetail(Request $request, PaytrService $paytrService)
    {
        $validator = Validator::make($request->all(), [
            'bin' => ['required', 'string', 'min:6', 'max:8'],
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Gecersiz BIN bilgisi.',
            ]);
        }

        $bin = preg_replace('/\D/', '', (string) $request->input('bin')) ?? '';
        $bin = mb_substr($bin, 0, 8);

        try {
            $result = $paytrService->getBinDetail($bin);
        } catch (\Throwable $e) {
            Log::warning('PAYTR BIN DETAIL FAILED', [
                'bin' => $bin,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => 'failed',
                'message' => 'Kart altyapisi su an sorgulanamiyor.',
            ]);
        }

        return response()->json([
            'status' => (string) ($result['status'] ?? 'failed'),
            'bank' => (string) ($result['bank'] ?? ''),
            'brand' => (string) ($result['brand'] ?? ''),
            'schema' => (string) ($result['schema'] ?? ''),
            'card_type' => (string) ($result['cardType'] ?? ''),
            'allow_non3d' => (string) ($result['allow_non3d'] ?? ''),
            'raw' => $result,
        ]);
    }
}
