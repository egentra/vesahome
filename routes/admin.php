<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\SizePackageController;
use App\Http\Controllers\Admin\ProductCommentController;
use App\Http\Controllers\Admin\HaliModelleri\HaliModelController;
use App\Http\Controllers\Admin\Banners\BannerSliderController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\Collection\CollectionController;
use App\Http\Controllers\Admin\Brand\BrandController;
use App\Http\Controllers\Admin\PageController;

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');


        // PRODUCTS
        Route::get('/products', [ProductController::class, 'index'])
            ->name('products.index');

        Route::get('/products/create', [ProductController::class, 'create'])
            ->name('products.create');

        Route::post('/products', [ProductController::class, 'store'])
            ->name('products.store');

        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])
            ->name('products.edit');

        Route::put('/products/{product}', [ProductController::class, 'update'])
            ->name('products.update');

        Route::delete('/products/{product}', [ProductController::class, 'destroy'])
            ->name('products.destroy');

        Route::post('/products/{product}/translate', [ProductController::class, 'translate'])
            ->name('products.translate');

        // ORDERS
        Route::get('/orders', [OrderController::class, 'index'])
            ->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])
            ->name('orders.show');
        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
            ->name('orders.updateStatus');

        // CUSTOMERS
        Route::get('/customers', [CustomerController::class, 'index'])
            ->name('customers.index');
        Route::get('/customers/{user}', [CustomerController::class, 'show'])
            ->name('customers.show');


        // CATEGORIES
        Route::resource('categories', HaliModelController::class)->except(['show']);
        // COUPONS
        Route::resource('coupons', CouponController::class)->except(['show']);
        // SIZE PACKAGES
        Route::resource('size-packages', SizePackageController::class)->except(['show']);
        Route::get('/product-comments', [ProductCommentController::class, 'index'])->name('product-comments.index');
        Route::patch('/product-comments/{comment}/approve', [ProductCommentController::class, 'approve'])->name('product-comments.approve');
        Route::patch('/product-comments/{comment}/reject', [ProductCommentController::class, 'reject'])->name('product-comments.reject');

        Route::resource('banners', BannerSliderController::class)->except(['show']);

        // PAGES (CMS)
        Route::get('/pages', [PageController::class, 'index'])->name('pages.index');
        Route::get('/pages/{page}/edit', [PageController::class, 'edit'])->name('pages.edit');
        Route::put('/pages/{page}', [PageController::class, 'update'])->name('pages.update');
        Route::post('/pages/{page}/translate', [PageController::class, 'translate'])->name('pages.translate');

        // BRANDS & COLLECTIONS (modal CRUD uses JSON endpoints)
        Route::resource('brands', BrandController::class)->except(['create', 'edit']);
        Route::resource('collections', CollectionController::class)->except(['create', 'edit']);

});
