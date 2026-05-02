<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Frontend\Products\FrontendProductController;
use App\Http\Controllers\Blog\ABlogController;
use App\Http\Controllers\BlogV2Controller;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\PortfolioV2Controller;
use App\Http\Controllers\ContactController;
use Illuminate\Http\Request;
use App\Http\Controllers\Frontend\HaliModelleri\HaliModelController;
use App\Http\Controllers\Frontend\HaliModelleri\Category\CategoryController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\WishlistController;
use App\Http\Controllers\Auth\UserRegisterController;
use App\Http\Controllers\Auth\UserLoginController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\Collections\CollectionController as FrontendCollectionController;




// root isteğini locale'ye yönlendir (opsiyonel ama önerilir)
Route::get('/', function () {

    $locale = session('locale');

    if (!$locale) {
        $locale = request()->getPreferredLanguage(config('locales.supported'))
            ?? config('locales.fallback');
    }

    return redirect('/' . $locale);
});

// PAYTR callback/redirect endpoints (locale'siz olmalı)
Route::post('/payment/paytr/callback', [CheckoutController::class, 'paytrCallback'])->name('paytr.callback');
Route::get('/payment/paytr/ok', [CheckoutController::class, 'paytrOk'])->name('paytr.ok');
Route::get('/payment/paytr/fail', [CheckoutController::class, 'paytrFail'])->name('paytr.fail');

// locale prefixli route grubu — burada middleware sınıfını doğrudan ekliyoruz
Route::group([
    'prefix' => '{locale}',
    'where' => ['locale' => implode('|', config('locales.supported'))],
    'middleware' => [\App\Http\Middleware\LocaleDetectMiddleware::class],
], function () {

    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::get('/hali-models', [HaliModelController::class, 'index'])->name('halimodel.index');

    Route::get('/index-v2', [HomeController::class, 'indexV2']);
    Route::get('/index-v3', [HomeController::class, 'indexV3']);
    Route::get('/index-v4', [HomeController::class, 'indexV4']);
    Route::get('/index-v5', [HomeController::class, 'indexV5']);
    Route::get('/index-v6', [HomeController::class, 'indexV6']);

    Route::get('/about', [HomeController::class, 'about']);
    Route::get('/pricing', [HomeController::class, 'pricing']);
    Route::get('/team', [HomeController::class, 'team']);
    Route::get('/our-clients', [HomeController::class, 'ourClients']);
    Route::get('/faq', [HomeController::class, 'faq']);
    Route::get('/terms-and-conditions', [HomeController::class, 'termsAndConditions']);

    Route::get('/portfolio-v1', [HomeController::class, 'portfolioV1'])->name('portfolio-v1');
    Route::get('/portfolio-v2', [HomeController::class, 'portfolioV2'])->name('portfolio-v2');
    Route::get('/portfolio-v3', [HomeController::class, 'portfolioV3'])->name('portfolio-v3');

    Route::get('/portfolio-details-v1', [HomeController::class, 'portfolioDetailsV1']);
    Route::get('/portfolio-details-v1/{title}', [PortfolioController::class, 'show'])->name('portfolio-details-v1');

    Route::get('/portfolio-details-v2', [HomeController::class, 'portfolioDetailsV2']);
    Route::get('/portfolio-details-v2/{title}', [PortfolioV2Controller::class, 'show'])->name('portfolio-details-v2');

    Route::get('/error', [HomeController::class, 'error']);

    Route::get('/my-profile', [HomeController::class, 'myProfile']);
    Route::get('/my-account', [HomeController::class, 'myAccount']);
    Route::get('/edit-account', [HomeController::class, 'editAccount']);
    Route::get('/order-history', [HomeController::class, 'orderHistory']);
    Route::get('/order-tracking', [HomeController::class, 'orderTracking'])->name('order.tracking');
    Route::post('/order-tracking', [HomeController::class, 'orderTrackingSearch'])->name('order.tracking.search');
    Route::post('/order-tracking/verify', [HomeController::class, 'orderTrackingVerify'])->name('order.tracking.verify');

    Route::get('/login', [UserLoginController::class, 'create'])->name('login');
    Route::post('/login', [UserLoginController::class, 'store'])->name('login.store');
    Route::post('/logout', [UserLoginController::class, 'destroy'])->name('logout');
    Route::post('/login/verify', [UserLoginController::class, 'verifyOtp'])->name('login.verify');
    Route::get('/register', [UserRegisterController::class, 'create'])->name('register');
    Route::post('/register', [UserRegisterController::class, 'store'])->name('register.store');
    Route::get('/forger-password', [HomeController::class, 'forgerPassword']);
    Route::get('/coming-soon', [HomeController::class, 'comingSoon'])->name('coming-soon');
    Route::get('/thank-you', [HomeController::class, 'thankYou']);

    Route::get('/shipping-method', [HomeController::class, 'shippingMethod']);
    Route::get('/payment-method', [HomeController::class, 'paymentMethod']);
    Route::get('/invoice', [HomeController::class, 'invoice']);
    Route::get('/payment-confirmation', [HomeController::class, 'paymentConfirmation']);
    Route::get('/payment-success', [HomeController::class, 'paymentSuccess']);
    Route::get('/payment-failure', [HomeController::class, 'paymentFailure']);

    Route::get('/products', [FrontendProductController::class, 'shopV1'])->name('shop-v1');
    Route::get('/collections/{collection}', [FrontendCollectionController::class, 'show'])->name('collections.show');

    // HEADER CART → Mini Cart için
    Route::get('/cart/header', [CartController::class, 'getHeaderCart'])->name('cart.header');

        // CART LIST (Sepet içeriği JSON)
    Route::get('/cart/items', [CartController::class, 'index'])->name('cart.items');

    Route::get('/cart/page', [CartController::class, 'page'])->name('cart.page');
    Route::post('/cart/apply-coupon', [CartController::class, 'applyCoupon'])->name('cart.apply.coupon');
    Route::post('/cart/remove-coupon', [CartController::class, 'removeCoupon'])->name('cart.remove.coupon');
    Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->whereNumber('id')->name('cart.remove');

        // ADD TO CART (POST)
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');

    // WISHLIST
    Route::prefix('wishlist')->name('wishlist.')->group(function () {
        Route::get('/items', [WishlistController::class, 'index'])->name('items');
        Route::get('/', [WishlistController::class, 'page'])->name('page');
        Route::post('/add', [WishlistController::class, 'add'])->name('add');
        Route::match(['POST', 'DELETE'], '/{id}', [WishlistController::class, 'remove'])->whereNumber('id')->name('remove');
    });


    Route::get('/shop-v2', [HomeController::class, 'shopV2'])->name('shop-v2');
    Route::get('/shop-v3', [HomeController::class, 'shopV3'])->name('shop-v3');
    Route::get('/shop-v4', [HomeController::class, 'shopV4'])->name('shop-v4');

    //Route::get('/kategoriler', [CategoryController::class, 'index'])->name('category.index');

    //Route::get('/kategori/{slug}', [CategoryController::class, 'show'])->name('category.show');

    Route::get('/{segment}/{slug}', [CategoryController::class, 'show'])->name('category.show')->where([
        'segment' => implode('|', array_values(config('locales.route_segments.category'))),
    ]);

    Route::get('/{segment}', [CategoryController::class, 'index'])->name('category.index')->where([
        'segment' => implode('|', array_values(config('locales.route_segments.categories'))),
    ]);



    Route::get('/product-category', [HomeController::class, 'productCategory']);

    //Route::get('/product-details/{title}', [FrontendProductController::class, 'show'])->name('product-details');
    Route::get('/ar-view/{product}', [FrontendProductController::class, 'arView'])->name('product.ar.view');
    Route::get('/tag/{slug}', [FrontendProductController::class, 'tag'])->name('product.tag');
    Route::post('/products/{product}/comments', [FrontendProductController::class, 'storeComment'])
        ->middleware('auth')
        ->name('product.comments.store');

    Route::get('/{segment}/{product}',       [FrontendProductController::class, 'show'] )->name ('product.show')
     ->where([
         'segment' => implode('|', config('locales.route_segments.product')),
     ]);
    //Route::get('/product-details', [HomeController::class, 'productDetails']);

    Route::get('/cart/header', \App\Http\Controllers\Frontend\Cart\CartHeaderController::class)->name('cart.header');

    Route::get('/header-cart', [CartController::class, 'header'])->name('cart.header');



    Route::get('/cart', [HomeController::class, 'cart'])->name('cart');
    //Route::get('/checkout', [HomeController::class, 'checkout'])->name('checkout');
    Route::prefix('checkout')->name('checkout.')->group(function () {

        // Checkout sayfası
        Route::get('/', [CheckoutController::class, 'index'])->name('index');

        // Sipariş oluşturma
        Route::post('/', [CheckoutController::class, 'store'])->name('store');
        Route::get('/paytr/{order_number}', [CheckoutController::class, 'paytr'])->name('paytr');
        Route::post('/paytr/bin-detail', [CheckoutController::class, 'paytrBinDetail'])->name('paytr.bin-detail');

        // Başarılı sayfa
        Route::get('/success/{order_number}', [CheckoutController::class, 'success'])->name('success');

    });

    Route::get('/blog-v1', [HomeController::class, 'blogV1']);
    Route::get('/blog-v2', [HomeController::class, 'blogV2']);

    Route::get('/blog-details-v1', [HomeController::class, 'blogDetailsV1']);


    Route::get('/blog-details-v2', [HomeController::class, 'blogDetailsV2']);
    Route::get('/blog-details-v2/{title}', [BlogV2Controller::class, 'show'])->name('blog-details-v2');



    Route::get('/blog-tag', [HomeController::class, 'blogTag']);

    Route::get('/short-code', [HomeController::class, 'shortCode']);

    Route::get('/contact', [HomeController::class, 'contact']);

    Route::get('/contactus', [ContactController::class, 'show'])->name('contact.show');
    Route::post('/contactus', [ContactController::class, 'send'])->name('contact.send');



    // BLOG INDEX (liste)
    Route::get('/blog', [ABlogController::class, 'index'])->name('blog.index');

    // CATEGORY
    Route::get('/blog/category/{slug}', [ABlogController::class, 'category'])->name('blog.category');

    // TAG
    Route::get('/blog/tag/{slug}', [ABlogController::class, 'tag'])->name('blog.tag');

    // BLOG DETAIL (asıl detay)
    Route::get('/blog/{slug}', [ABlogController::class, 'show'])->name('blog.details');

    Route::post('/blog/{blogId}/comment', [ABlogController::class, 'storeComment'])->name('blog.comment.store');
});



require __DIR__.'/admin.php';
