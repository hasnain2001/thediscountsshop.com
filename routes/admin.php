<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\LanguageController;
use App\Http\Controllers\Admin\NetworkController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\StoreController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\SearchController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\MessageController;

// Admin routes
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::controller(AdminController::class)->group(function () {
        Route::get('/dashboard', 'dashboard')->name('dashboard');
        Route::resource('/user', AdminController::class)->names('user');
        Route::delete('/user/deleteSelected', 'deleteSelected')->name('users.deleteSelected');
        Route::get('/settings', 'settings')->name('settings');
        Route::get('/reports', 'reports')->name('reports');
    });

    Route::resource('/notifications', NotificationController::class)->names('notifications');
    Route::resource('/messages', MessageController::class)->names('messages');
    Route::resource('/language', LanguageController::class)->names('language');

    Route::resource('/network', NetworkController::class)->names('network');

    Route::resource('/category', CategoryController::class)->names('category');

    Route::resource('/store', StoreController::class)->names('store');
    Route::delete('/store/deleteSelected', [StoreController::class, 'deleteSelected'])->name('store.deleteSelected');

    Route::resource('/coupon', CouponController::class)->names('coupon');
    Route::post('coupon/update-order',[CouponController::class,'updateOrder'])->name('coupon.update-order');

    Route::resource('/blog', BlogController::class)->names('blog');
    Route::delete('/blog/deleteSelected', [BlogController::class, 'deleteSelected'])->name('blog.deleteSelected');

    Route::controller(SearchController::class)->name('')->group(function () {
    Route::get('/search/store', 'searchStores')->name('search.store');
    Route::get('/search/store/coupons', 'searchStoresCoupons')->name('search.store.coupons');
    Route::get('/search',  'search')->name('search');
    Route::get('/search_results',  'searchResults')->name('search_results');
    });
    Route::resource('/slider', SliderController::class)->names('slider');
    Route::patch('/{slider}/toggle-status', [SliderController::class, 'toggleStatus'])->name('slider.toggle-status');
    Route::get('/export', [SliderController::class, 'export'])->name('slider.export');

    
});