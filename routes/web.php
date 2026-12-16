<?php
require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
require __DIR__.'/employee.php';

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\ContactController;
use App\Http\Middleware\Localization;

  Route::middleware([Localization::class])->group(function () {
    Route::group(['prefix' => '{lang}',], function () {
    Route::get('/imprint', function () {return view('front-end.imprint');})->name('imprint');
    Route::get('/privacy', function () { return view('front-end.privacy'); })->name('privacy');
    Route::get('/terms', function () { return view('front-end.terms'); })->name('terms');
    Route::get('/about', function () { return view('front-end.about'); })->name('about');
    Route::get('/contact',[ContactController::class, 'index'])->name('contact');

        });
      });
    Route::middleware([Localization::class])->group(function () {
        Route::controller(HomeController::class)->group(function () {
            Route::get('/{lang?}', 'index')->name('home');
            Route::get('store/{slug}', function($slug) {return app(HomeController::class)->StoreDetails('en', $slug, request());})->name('store.detail');
            Route::get('/{lang}/store/{slug}', [HomeController::class, 'StoreDetails'])->name('store_details.withLang');
            Route::get('{lang?}/category', 'category')->name('category.index');
            Route::get('{lang?}/blog', 'blog')->name('blogs.index');
            Route::get('{lang?}/guides', 'blog')->name('guides.index');
            Route::get('{lang?}/lifestyle', 'blog')->name('lifestyle.index');
            Route::get('/blog/{slug}',function($slug) {return app(HomeController::class)->blog_detail('en', $slug, request());})->name('blog.detail');
            Route::get('/{lang}/blog/{slug}', 'blog_detail')->name('blog-details.withLang');
            Route::get('{lang?}/contributors', 'contributors')->name('contributors');
        });
    });

    Route::controller(CouponController::class)->group(function () {
        Route::post('/update-clicks', 'updateClicks')->name('update.clicks');
        Route::get('/clicks/{couponId}',  'openCoupon')->name('open.coupon');
     });
   Route::controller(SearchController::class)->group(function () {
            Route::get('/Search/Store', 'search')->name('search');
            Route::get('/Search/Stores', 'searchResults')->name('search_results');
     });
        Route::controller(SitemapController::class)->group(function () {
            Route::get('/sitemap.xml', 'index')->name('sitemap.xml');
            Route::get('/generate-sitemap', 'generate')->name('generate-sitemap');
        });

    Route::get('/category/{slug}', [HomeController::class, 'category_detail'])->name('category.detail');
    Route::post('/contact',[ContactController::class, 'store'])->name('contact.store');
    Route::middleware(['auth', 'role:admin,employee'])->group(function () {
    Route::controller(HomeController::class)->group(function () {
    Route::get('/{lang?}/stores', 'stores')->name('stores.index');
    Route::get('{lang?}/coupon', 'coupons')->name('coupons.index');
    Route::get('{lang?}/deal', 'deal')->name('deals.index');
    Route::get('{lang?}/coupon/{slug}', 'coupon_detail')->name('coupon.detail');
    });
    });