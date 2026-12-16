<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ColorController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductImageController;
use App\Http\Controllers\Admin\ProductVariantController;
use App\Http\Controllers\Admin\SizeController;
use App\Http\Controllers\Admin\StoreSettingController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [LoginController::class, 'create'])->name('login');
        Route::post('/login', [LoginController::class, 'store'])->name('login.store');
    });

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('colors', ColorController::class)->except(['show']);
        Route::resource('sizes', SizeController::class)->except(['show']);

        Route::resource('products', ProductController::class)->except(['show']);
        Route::resource('products.variants', ProductVariantController::class)
            ->except(['show'])
            ->scoped();

        Route::prefix('products/{product}')->name('products.')->group(function () {
            Route::get('images', [ProductImageController::class, 'index'])->name('images.index');
            Route::post('images', [ProductImageController::class, 'store'])->name('images.store');
            Route::put('images/{image}', [ProductImageController::class, 'update'])->name('images.update');
            Route::delete('images/{image}', [ProductImageController::class, 'destroy'])->name('images.destroy');
        });

        Route::resource('banners', BannerController::class)->except(['show']);

        Route::get('/settings', [StoreSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [StoreSettingController::class, 'update'])->name('settings.update');

        Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    });
});