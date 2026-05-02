<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderTrackingCodeMail;
use App\Models\Frontend\Collections\Collection;
use App\Models\Frontend\HaliModelleri\HaliModel;
use App\Models\Frontend\Products\Product;
use App\Models\Blog\Blog;
use App\Models\Order;
use App\Models\Page;
use App\Support\CommerceCurrency;

class HomeController extends Controller
{
    public function index()
    {
    /* ------------------------------------------------------
     * 1) KATEGORİLER
     * ------------------------------------------------------ */
        $categories = HaliModel::active()
            ->orderBy('order')
            ->with([
                'products' => function ($q) {
                    $q->select('id', 'category_id')
                        ->whereHas('details')
                        ->with(['details:id,product_id,images']);
                }
            ])
            ->withCount([
                'products as products_with_details_count' => function ($q) {
                    $q->whereHas('details');
                }
            ])
            ->take(10)
            ->get()
            ->filter(fn($cat) => $cat->products_with_details_count > 0)
            ->values();


        /* ------------------------------------------------------
     * 2) AKILLI "SON EKLENENLER"
     * ------------------------------------------------------ */
        $newProducts = Product::active()
            ->with(['details', 'brand'])
            ->whereHas('details')
            ->where('created_at', '>=', now()->subDays(10))
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get();

        if ($newProducts->count() < 8) {
            $needed = 8 - $newProducts->count();

            $fillProducts = Product::active()
                ->with(['details', 'brand'])
                ->whereHas('details')
                ->whereNotIn('id', $newProducts->pluck('id'))
                ->orderBy('id', 'desc')
                ->take($needed)
                ->get();

            $latestProducts = $newProducts->merge($fillProducts);
        } else {
            $latestProducts = $newProducts;
        }


        /* ------------------------------------------------------
     * 3) FEATURED ÜRÜNLER
     * ------------------------------------------------------ */
        $currency = CommerceCurrency::current();

        $priceColumn = match ($currency) {
            'TRY' => 'price_try',
            'EUR' => 'price_eur',
            'USD' => 'price_usd',
            default => 'price_usd',
        };

        $discountColumn = match ($currency) {
            'TRY' => 'discount_price_try',
            'EUR' => 'discount_price_eur',
            'USD' => 'discount_price_usd',
            default => 'discount_price_usd',
        };

        $orderRating = "(SELECT rating_avg FROM product_details WHERE product_details.product_id = products.id LIMIT 1)";

        $orderPrice = "COALESCE(
        (SELECT $discountColumn FROM product_details WHERE product_details.product_id = products.id LIMIT 1),
        (SELECT $priceColumn FROM product_details WHERE product_details.product_id = products.id LIMIT 1)
    )";

        $featuredProducts = Product::active()
            ->whereHas('details')
            ->with(['details', 'brand'])
            ->orderByRaw("CASE WHEN $orderRating IS NOT NULL THEN 0 ELSE 1 END")
            ->orderByRaw("$orderRating DESC")
            ->orderByRaw("$orderPrice DESC")
            ->take(6)
            ->get();


        /* ------------------------------------------------------
     * 4) FEATURED PRODUCTS → Sol 4 + Sağ 2 AYIR
     * ------------------------------------------------------ */
        $featuredLeft  = $featuredProducts->slice(0, 4);
        $featuredRight = $featuredProducts->slice(4, 2);


        $blogs = Blog::where('is_active', 1)
            ->orderBy('published_at', 'desc')
            ->take(6)
            ->get();


        /* ------------------------------------------------------
        * 5) HOMEPAGE BANNERS
        * ------------------------------------------------------ */
        $banners = \App\Models\BannerSlider::query()
            ->active()
            ->ordered()
            ->get([
                'id',
                'title',
                'description',
                'button_text',
                'button_link',
                'banner_image',
                'theme_color',
                'sort_order',
                'is_active',
            ]);


        return view('index', compact(
            'categories',
            'latestProducts',
            'featuredProducts',
            'featuredLeft',
            'featuredRight',
            'blogs',
            'banners'
        ));
    }


    public function indexV2()
    {
        return view('index-v2');
    }

    public function indexV3()
    {
        return view('index-v3');
    }

    public function indexV4()
    {
        return view('index-v4');
    }

    public function indexV5()
    {
        return view('index-v5');
    }

    public function indexV6()
    {
        return view('index-v6');
    }

    public function about()
    {
        $page = Page::query()
            ->active()
            ->where('key', 'about')
            ->first();

        return view('about', compact('page'));
    }

    public function pricing()
    {
        return view('pricing');
    }

    public function team()
    {
        return view('team');
    }

    public function ourClients()
    {
        return view('our-clients');
    }

    public function faq()
    {
        return view('faq');
    }

    public function termsAndConditions()
    {
        return view('terms-and-conditions');
    }

    public function portfolioV1(Request $request)
    {
        // DB'den aktif koleksiyonları al (brand eager load)
        $collections = Collection::with('brand')
            ->where('is_active', 1)
            ->orderBy('order', 'asc')
            ->take(12)
            ->get();

        // DB verisini frontend'e uyacak formata dönüştür (örnek veri yok)
        $portfolios = $collections->map(function ($c) {
            // resim: öncelik accessor (image_url), sonra storage path, son olarak null (blade fallback'ine bırak)
            if (!empty($c->image_url)) {
                $img = $c->image_url;
            } elseif (!empty($c->image) && Storage::disk('public')->exists($c->image)) {
                $img = Storage::disk('public')->url($c->image);
            } elseif (!empty($c->image)) {
                // bazı geliştirme durumlarında disk.exists false dönebilir; yine de dene
                $img = asset('storage/' . ltrim($c->image, '/'));
            } else {
                $img = null;
            }

            return [
                'id'    => $c->id,
                'img'   => $img,
                'title' => $c->name,
                'tag'   => $c->brand->name ?? '',
                'url'   => url(app()->getLocale() . '/koleksiyon/' . ($c->slug ?? '')),
                '_raw'  => $c, // gerekirse blade içinde daha fazlasına erişim
            ];
        })->toArray();

        return view('portfolio-v1', compact('portfolios'));
    }

    public function portfolioV2()
    {
        return view('portfolio-v2');
    }

    public function portfolioV3()
    {
        return view('portfolio-v3');
    }


    public function portfolioDetailsV1()
    {
        return view('portfolio-details-v1');
    }

    public function portfolioDetailsV2()
    {
        return view('portfolio-details-v2');
    }

    public function error()
    {
        return view('error');
    }

    public function myProfile()
    {
        if (!Auth::check()) {
            return redirect()
                ->route('login', ['locale' => app()->getLocale()])
                ->with('error', 'Devam etmek için giriş yapmalısınız.');
        }

        $user = Auth::user();

        $recentOrders = Order::query()
            ->where('user_id', $user->id)
            ->latest('id')
            ->take(5)
            ->get();

        return view('my-profile', compact('user', 'recentOrders'));
    }

    public function myAccount()
    {
        if (!Auth::check()) {
            return redirect()
                ->route('login', ['locale' => app()->getLocale()])
                ->with('error', 'Devam etmek için giriş yapmalısınız.');
        }

        $user = Auth::user();

        $ordersQuery = Order::query()->where('user_id', $user->id);

        $orders = (clone $ordersQuery)
            ->latest('id')
            ->take(6)
            ->get();

        $orderStats = [
            'total_orders' => (clone $ordersQuery)->count(),
            'pending_orders' => (clone $ordersQuery)->where('status', 'pending')->count(),
            'completed_orders' => (clone $ordersQuery)->where('status', 'completed')->count(),
            'total_spent' => (float) ((clone $ordersQuery)->sum('grand_total') ?? 0),
            'last_order_at' => optional((clone $ordersQuery)->latest('id')->first())->created_at,
        ];

        return view('my-account', compact('user', 'orders', 'orderStats'));
    }

    public function editAccount()
    {
        return view('edit-account');
    }

    public function orderHistory()
    {
        return view('order-history');
    }

    public function orderTracking(Request $request)
    {
        if ($request->boolean('reset')) {
            session()->forget('order_tracking_verification');
        }

        $pendingVerification = session('order_tracking_verification');

        if (
            is_array($pendingVerification)
            && isset($pendingVerification['expires_at'])
            && (int) $pendingVerification['expires_at'] <= time()
        ) {
            session()->forget('order_tracking_verification');
            $pendingVerification = null;
        }

        return view('order-tracking', [
            'pendingVerification' => $pendingVerification,
        ]);
    }

    public function orderTrackingSearch(Request $request)
    {
        $validated = $request->validate([
            'order_number' => 'required|string|max:50',
        ]);

        $orderNumber = trim((string) $validated['order_number']);

        $order = Order::query()
            ->whereRaw('LOWER(order_number) = ?', [strtolower($orderNumber)])
            ->first();

        if (!$order) {
            return back()->withInput()->with('error', __('order_tracking.errors.order_not_found'));
        }

        $verificationCode = (string) random_int(100000, 999999);
        $email = (string) $order->billing_email;
        $emailMasked = preg_replace('/(^.).*(@.*$)/', '$1***$2', $email) ?: $email;
        $locale = app()->getLocale();

        try {
            Mail::to($email)->send(
                new OrderTrackingCodeMail(
                    code: $verificationCode,
                    locale: $locale
                )
            );
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', __('order_tracking.errors.send_code_failed'));
        }

        session()->put('order_tracking_verification', [
            'order_number' => $order->order_number,
            'code_hash' => hash('sha256', $verificationCode),
            'email_masked' => $emailMasked,
            'attempts' => 0,
            'expires_at' => now()->addMinutes(10)->timestamp,
        ]);

        return redirect()->route('order.tracking', ['locale' => app()->getLocale()])
            ->with('success', __('order_tracking.success.code_sent'));
    }

    public function orderTrackingVerify(Request $request)
    {
        $validated = $request->validate([
            'verification_code' => 'required|digits:6',
        ]);

        $pending = session('order_tracking_verification');
        if (!is_array($pending)) {
            return redirect()
                ->route('order.tracking', ['locale' => app()->getLocale()])
                ->with('error', __('order_tracking.errors.session_not_found'));
        }

        if ((int) ($pending['expires_at'] ?? 0) <= time()) {
            session()->forget('order_tracking_verification');
            return redirect()
                ->route('order.tracking', ['locale' => app()->getLocale()])
                ->with('error', __('order_tracking.errors.code_expired'));
        }

        $attempts = (int) ($pending['attempts'] ?? 0);
        if ($attempts >= 5) {
            session()->forget('order_tracking_verification');
            return redirect()
                ->route('order.tracking', ['locale' => app()->getLocale()])
                ->with('error', __('order_tracking.errors.too_many_attempts'));
        }

        $inputHash = hash('sha256', (string) $validated['verification_code']);
        if (!hash_equals((string) ($pending['code_hash'] ?? ''), $inputHash)) {
            $pending['attempts'] = $attempts + 1;
            session()->put('order_tracking_verification', $pending);
            return back()->with('error', __('order_tracking.errors.invalid_code'));
        }

        $orderNumber = (string) ($pending['order_number'] ?? '');
        session()->forget('order_tracking_verification');

        return redirect()->route('checkout.success', [
            'locale' => app()->getLocale(),
            'order_number' => $orderNumber,
        ]);
    }

    public function wishlist()
    {
        return view('wishlist');
    }

    public function login()
    {
        return view('login');
    }

    public function register()
    {
        return view('register');
    }

    public function forgerPassword()
    {
        return view('forger-password');
    }

    public function comingSoon()
    {
        return view('coming-soon');
    }

    public function thankYou()
    {
        return view('thank-you');
    }

    public function shippingMethod()
    {
        return view('shipping-method');
    }

    public function paymentMethod()
    {
        return view('payment-method');
    }

    public function invoice()
    {
        return view('invoice');
    }

    public function paymentConfirmation()
    {
        return view('payment-confirmation');
    }

    public function paymentSuccess()
    {
        return view('payment-success');
    }

    public function paymentFailure()
    {
        return view('payment-failure');
    }

    public function shopV1()
    {
        return view('shop-v1');
    }

    public function shopV2()
    {
        return view('shop-v2');
    }

    public function shopV3()
    {
        return view('shop-v3');
    }

    public function shopV4()
    {
        return view('shop-v4');
    }

    public function productCategory()
    {
        return view('product-category');
    }

    public function productDetails()
    {
        return view('product-details');
    }

    public function cart()
    {
        return view('cart');
    }

    public function checkout()
    {
        return view('checkout');
    }

    public function blogV1()
    {
        return view('blog-v1');
    }

    public function blogV2()
    {
        return view('blog-v2');
    }

    public function blogDetailsV1()
    {
        return view('blog-details-v1');
    }

    public function blogDetailsV2()
    {
        return view('blog-details-v2');
    }

    public function blogDetailsV3()
    {
        return view('blog-details-v3');
    }

    public function blogTag()
    {
        return view('blog-tag');
    }

    public function shortCode()
    {
        return view('short-code');
    }

    public function contact()
    {
        return view('contact');
    }
}
