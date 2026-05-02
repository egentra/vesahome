<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Models\Frontend\Products\Product;
use App\Models\Frontend\Products\ProductDetail;
use App\Models\Frontend\Products\ProductSize;
use App\Models\Frontend\Cart\Cart;
use App\Services\CouponService;
use App\Support\CommerceCurrency;
use Carbon\Carbon;


class CartController extends Controller
{

    public function cartDeviceId(): string
    {
        if (!session()->has('device_id')) {
            session()->put('device_id', (string) Str::uuid());
        }

        return session()->get('device_id');
    }


    /**
     * ÜRÜNÜ SEPETE EKLE
     */
    public function index(Request $request)
    {
        $userId = Auth::id();
        $deviceId = $this->cartDeviceId();

        // Hem user hem device ID eşlemesi
        $items = Cart::with(['product', 'productDetail', 'productSize'])
            ->when($userId, fn($q) => $q->where('user_id', $userId))
            ->when(!$userId && $deviceId, fn($q) => $q->where('device_id', $deviceId))
            ->orderBy('id', 'desc')
            ->get();

        $subtotal = $items->sum('total_price');

        return response()->json([
            'items' => $items,
            'subtotal' => number_format($subtotal, 2),
            'count' => $items->count(),
        ]);
    }



    public function add(Request $request)
    {
        // ---------------------------------------------------
        // 1) VALIDATION
        // ---------------------------------------------------
        $validated = $request->validate([
            'product_id'        => 'required|integer|exists:products,id',
            'product_detail_id' => 'required|integer|exists:product_details,id',
            'quantity'          => 'nullable|integer|min:1',

            'size'  => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',

            'is_custom_size'   => 'nullable|boolean',
            'custom_width_cm'  => 'nullable|numeric|min:1|max:10000',
            'custom_length_cm' => 'nullable|numeric|min:1|max:10000',
            'product_size_id'  => 'nullable|integer|exists:product_sizes,id',
        ]);

        $quantity = max(1, (int) ($validated['quantity'] ?? 1));

        // ---------------------------------------------------
        // 2) PRODUCT & DETAIL
        // ---------------------------------------------------
        $product = Product::findOrFail($validated['product_id']);

        $detail = ProductDetail::find($validated['product_detail_id'])
            ?? $product->details()->first();

        if (!$detail) {
            return redirect()->back()->with('error', __('cart.product_detail_not_found'));
        }

        // ---------------------------------------------------
        // 3) SIZE MODEL
        // ---------------------------------------------------

        $productSize = null;
        if (!empty($validated['product_size_id'])) {
            $productSize = ProductSize::find($validated['product_size_id']);
        }

        $isCustom = !empty($validated['is_custom_size']);

        // 🔥 TÜM RULOLARI AL
        $rollSizes = ProductSize::where('product_id', $product->id)
            ->whereNull('height_cm')
            ->where('is_active', 1)
            ->orderBy('width_cm', 'asc')
            ->get();

        $requestedWidth = floatval($validated['custom_width_cm'] ?? 0);

        $isRoll = $rollSizes->isNotEmpty() && $requestedWidth > 0;

        // ---------------------------------------------------
        // VALIDATION
        // ---------------------------------------------------

        if ($isRoll && empty($validated['custom_length_cm'])) {
            return redirect()->back()->with('error', __('cart.custom_length_required'));
        }

        if ($isCustom && (!$validated['custom_width_cm'] || !$validated['custom_length_cm'])) {
            return redirect()->back()->with('error', __('cart.custom_size_required'));
        }

        // ---------------------------------------------------
        // 4) CART KEY
        // ---------------------------------------------------

        $userId   = Auth::id();
        $deviceId = $this->cartDeviceId();

        if (!$request->cookie('device_id')) {
            cookie()->queue(cookie('device_id', $deviceId, 60 * 24 * 30));
        }

        $cartKey = $request->cookie('cart_key');

        if (!$cartKey) {
            $cartKey = (string) \Str::uuid();
            cookie()->queue(cookie('cart_key', $cartKey, 60 * 24 * 30));
        }

        // ---------------------------------------------------
        // 5) CURRENCY
        // ---------------------------------------------------

        $existingCartCurrency = Cart::where('cart_key', $cartKey)
            ->where('status', 'active')
            ->value('currency');

        if ($existingCartCurrency) {
            $currency = $existingCartCurrency;
        } else {
            $currency = CommerceCurrency::current();
        }

        // ---------------------------------------------------
        // 6) PRICE
        // ---------------------------------------------------

        $priceColumn = match ($currency) {
            'TRY' => 'price_try',
            'USD' => 'price_usd',
            'EUR' => 'price_eur',
        };

        $discountColumn = match ($currency) {
            'TRY' => 'discount_price_try',
            'USD' => 'discount_price_usd',
            'EUR' => 'discount_price_eur',
        };

        $basePrice = (float) ($detail->{$priceColumn} ?? 0);
        $discountPrice = (float) ($detail->{$discountColumn} ?? 0);

        $discountExpiresAt = $detail->discount_expires_at
            ? Carbon::parse($detail->discount_expires_at)
            : null;

        $isDiscountActive = $discountExpiresAt && $discountExpiresAt->isFuture();

        $unitPrice = ($isDiscountActive && $discountPrice > 0)
            ? $discountPrice
            : $basePrice;

        // ---------------------------------------------------
        // 7) CALCULATION
        // ---------------------------------------------------

        $squareMeter = 0;
        $usesMeasurePricing = false;

        // 🔥 1) RULO (EN ÖNCE)
        if ($isRoll) {

            $length = floatval($validated['custom_length_cm']);

            $selectedRoll = null;

            foreach ($rollSizes as $roll) {
                if ($requestedWidth <= $roll->width_cm) {
                    $selectedRoll = $roll;
                    break;
                }
            }

            if (!$selectedRoll) {
                $maxWidth = $rollSizes->max('width_cm');

                return redirect()->back()->with(
                    'error',
                    __('cart.max_width_exceeded', ['max' => $maxWidth])
                );
            }

            $width = floatval($selectedRoll->width_cm);

            // 🔥 KRİTİK: GERÇEK WIDTH KAYDEDİLİR
            $appliedWidth = $width;
            $validated['product_size_id'] = $selectedRoll->id;

            $squareMeter = round(($width / 100) * ($length / 100), 4);
            $usesMeasurePricing = $squareMeter > 0;
        }

        // 🔥 2) CUSTOM
        elseif ($isCustom) {

            $width  = floatval($validated['custom_width_cm']);
            $length = floatval($validated['custom_length_cm']);

            $squareMeter = round(($width / 100) * ($length / 100), 4);
            $appliedWidth = $width;
            $usesMeasurePricing = $squareMeter > 0;
        }

        // 🔥 3) FIXED
        elseif ($productSize) {

            $width  = floatval($productSize->width_cm);
            $height = floatval($productSize->height_cm);

            $squareMeter = round(($width / 100) * ($height / 100), 4);
            $appliedWidth = $width;
            $usesMeasurePricing = $squareMeter > 0;
        }

        $rowTotal = $usesMeasurePricing
            ? round($squareMeter * $unitPrice * $quantity, 2)
            : round($unitPrice * $quantity, 2);

        // ---------------------------------------------------
        // 8) MERGE
        // ---------------------------------------------------

        $existing = Cart::where('cart_key', $cartKey)
            ->where('status', 'active')
            ->where('product_id', $product->id)
            ->where('product_detail_id', $detail->id)
            ->where('product_size_id', $validated['product_size_id'] ?? null)
            ->where('custom_width_cm', $validated['custom_width_cm'] ?? null)
            ->where('custom_length_cm', $validated['custom_length_cm'] ?? null)
            ->first();

        if ($existing) {

            if ($existing->currency !== $currency) {
                return redirect()->back()->with('error', __('cart.currency_conflict'));
            }

            $newQty = $existing->quantity + $quantity;

            $existingSquareMeter = (float) ($existing->calculated_square_meter ?? 0);
            $existingUsesMeasurePricing = $existingSquareMeter > 0 || (bool) $existing->is_custom_size;

            $newTotal = ($existingUsesMeasurePricing && $existingSquareMeter > 0)
                ? round($existingSquareMeter * $unitPrice * $newQty, 2)
                : round($unitPrice * $newQty, 2);

            $existing->update([
                'quantity'    => $newQty,
                'total_price' => $newTotal,
            ]);

            $cartRow = $existing;

        } else {

            $cartRow = Cart::create([
                'cart_key' => $cartKey,
                'status'   => 'active',
                'currency' => $currency,

                'user_id'   => $userId,
                'device_id' => $deviceId,

                'product_id'        => $product->id,
                'product_detail_id' => $detail->id,
                'product_size_id'   => $validated['product_size_id'] ?? null,

                'size'  => $validated['size'] ?? null,
                'color' => $validated['color'] ?? null,

                'is_custom_size'   => $isCustom,
                'custom_width_cm'  => $validated['custom_width_cm'] ?? null,
                'custom_length_cm' => $validated['custom_length_cm'] ?? null,

                'calculated_square_meter' => $squareMeter,
                'unit_price'  => $unitPrice,
                'total_price' => $rowTotal,

                'quantity' => $quantity,
            ]);
        }

        // ---------------------------------------------------
        // 9) TOTAL
        // ---------------------------------------------------

        $cartTotal = Cart::where('cart_key', $cartKey)
            ->where('status', 'active')
            ->sum('total_price');

        return redirect()->back()->with('success', __('cart.added_success'));
    }





    public function getHeaderCart(Request $request)
    {
        $deviceId = $this->cartDeviceId();
        $userId   = auth()->id();
        $locale   = app()->getLocale();

        $items = Cart::query()
            ->when($userId, fn($q) => $q->where('user_id', $userId))
            ->when(!$userId && $deviceId, fn($q) => $q->where('device_id', $deviceId))
            ->with(['product.category', 'productDetail'])
            ->get();

        $subtotal = $items->sum('total_price');

        return response()->json([
            'count'    => $items->count(),
            'subtotal' => number_format($subtotal, 2),

            'items'    => $items->map(function ($item) use ($locale) {

                // ❗ Görseller JSON formatında
                $images = json_decode($item->productDetail->images, true);
                $img = $images[0] ?? '/default.jpg';

                // ❗ Ürün ismi → 'name'
                $title = $item->product->name;

                // ❗ Varyant
                $variant = $item->size ?? $item->color ?? $item->productDetail->size ?? '-';

                return [
                    'id'      => $item->id,
                    'title'   => $title,
                    'variant' => $variant,
                    'image'   => $img,
                    'qty'     => $item->quantity,
                    'price'   => number_format($item->total_price, 2),
                    'url' => route('product.show', [
                        'locale'  => app()->getLocale(),
                        'segment' => config('locales.route_segments.product.' . app()->getLocale()),
                        'product' => $item->product,
                    ]),
                ];
            }),
        ]);
    }



    public function page(Request $request)
    {
        $deviceId = $this->cartDeviceId();
        $userId   = auth()->id();
        $locale   = app()->getLocale();

        $cartKey = $request->cookie('cart_key');

        if (!$cartKey) {
            return view('cart.show', [
                'cartItems'      => collect(),
                'subtotal'       => 0,
                'grandTotal'     => 0,
                'totalQuantity'  => 0,
                'totalSquareM'   => 0,
            ]);
        }

        $items = Cart::query()
            ->where('cart_key', $cartKey)
            ->where('status', 'active')
            ->with([
                'product',
                'product.detail',
                'product.category',
                'productDetail'
            ])
            ->orderByDesc('id')
            ->get()
            ->map(function ($item) use ($locale) {

                $product = $item->product;

                /*
            |--------------------------------------------------------------------------
            | Product Name (Locale)
            |--------------------------------------------------------------------------
            */

                $item->product_name =
                    $product->name_translated ??
                    $product->name ??
                    'Product';

                /*
            |--------------------------------------------------------------------------
            | Variant Text
            |--------------------------------------------------------------------------
            */

                $variant = [];

                if ($item->size) {
                    $variant[] = $item->size;
                }

                if ($item->color) {
                    $variant[] = $item->color;
                }

                if ($item->is_custom_size) {
                    $variant[] =
                        $item->custom_width_cm .
                        'x' .
                        $item->custom_length_cm .
                        ' cm';
                }

                $item->variant = implode(' / ', $variant);

                /*
            |--------------------------------------------------------------------------
            | Product Image
            |--------------------------------------------------------------------------
            */

                $item->image =
                    $product->main_image ??
                    optional($product->detail)->image;

                return $item;
            });

        /*
    |--------------------------------------------------------------------------
    | Totals
    |--------------------------------------------------------------------------
    */

        $subtotal = $items->sum('total_price');

        $totalQuantity = $items->sum('quantity');

        $totalSquareM = $items->sum(function ($item) {
            return $item->calculated_square_meter * $item->quantity;
        });

        /*
    |--------------------------------------------------------------------------
    | Future Fields
    |--------------------------------------------------------------------------
    */

        $shippingTotal = 0;
        /*
        /*
        |--------------------------------------------------------------------------
        | Coupon Control
        |--------------------------------------------------------------------------
        */

        $coupon = session('coupon');

        $discountTotal = 0;

        if ($coupon) {
            $couponModel = \App\Models\Coupon::find($coupon['coupon_id']);

            if (!$couponModel || !$couponModel->isValid()) {

                // 🔥 Geçersiz kuponu sil
                session()->forget('coupon');

                $discountTotal = 0;

            } else {

                // 🔥 Geçerliyse indirimi uygula
                $discountTotal = $coupon['discount'] ?? 0;
            }
        }

        $taxTotal      = 0;
        $discountTotal = min($discountTotal, $subtotal);
        $grandTotal = ($subtotal + $shippingTotal + $taxTotal) - $discountTotal;

        return view('cart.show', [
            'cartItems'     => $items,
            'subtotal'      => $subtotal,
            'grandTotal'    => $grandTotal,
            'totalQuantity' => $totalQuantity,
            'totalSquareM'  => round($totalSquareM, 4),

            'shippingTotal' => $shippingTotal,
            'discountTotal' => $discountTotal,
            'taxTotal'      => $taxTotal,
        ]);
    }

    public function header()
    {
        return view('frontend.partials.navbar._cart');
    }

    public function remove(Request $request, $locale, $id)
    {
        if (!is_numeric($id)) {
            return back()->with('error', 'Gecersiz sepet kaydi.');
        }

        $cartKey = (string) $request->cookie('cart_key');
        $userId = Auth::id();

        $itemQuery = Cart::query()
            ->where('id', (int) $id)
            ->where('status', 'active');

        if ($userId) {
            $itemQuery->where('user_id', $userId);
        } else {
            if ($cartKey === '') {
                return back()->with('error', 'Sepet bulunamadi.');
            }

            $itemQuery->where('cart_key', $cartKey);
        }

        $item = $itemQuery->first();

        if (!$item) {
            return back()->with('error', 'Sepet urunu bulunamadi.');
        }

        $item->update([
            'status' => 'removed',
        ]);

        return back()->with('success', 'Urun sepetten kaldirildi.');
    }

    public function applyCoupon(Request $request, CouponService $couponService)
    {
        $request->validate([
            'code' => 'required|string'
        ]);

        $cartKey = $request->cookie('cart_key');

        if (!$cartKey) {
            return back()->with('error', 'auth.cart_not_found');
        }

        $items = Cart::where('cart_key', $cartKey)
            ->where('status', 'active')
            ->get();

        $subtotal = $items->sum('total_price');

        $result = $couponService->apply(
            $request->code,
            auth()->user(),
            $subtotal
        );

        if (!$result['success']) {
            return back()->with('error', $result['message']);
        }

        // 🔥 SESSION’A YAZ
        session()->put('coupon', $result['data']);

        return back()->with('success', __('auth.coupon_applied'));
    }

    public function removeCoupon()
    {
        // Session'dan kuponu sil
        session()->forget('coupon');

        return back()->with('success', __('auth.coupon_removed'));
    }
}
