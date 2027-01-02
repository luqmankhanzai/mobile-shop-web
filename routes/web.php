<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Configuration\CategoryController;
use App\Http\Controllers\Configuration\CityController;
use App\Http\Controllers\Configuration\CompanyController;
use App\Http\Controllers\Configuration\ProductController;
use App\Http\Controllers\Configuration\ProductVariantColorController;
use App\Http\Controllers\Configuration\ProductVariantController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PlazaController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('home');
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::prefix('category')->name('category.')->controller(CategoryController::class)->group(function (): void {
        Route::get('/index', 'index')->name('index');
        Route::get('/get_data', 'get_data')->name('get_data');
        Route::post('/store', 'store')->name('store');
        Route::post('/update/{id}', 'update')->name('update');
        Route::get('/delete/{id}', 'delete')->name('delete');
        Route::post('/status', 'status')->name('status');
    });

    Route::prefix('city')->name('city.')->controller(CityController::class)->group(function (): void {
        Route::get('/index', 'index')->name('index');
        Route::get('/get_data', 'get_data')->name('get_data');
        Route::post('/store', 'store')->name('store');
        Route::post('/update/{id}', 'update')->name('update');
        Route::get('/delete/{id}', 'delete')->name('delete');
        Route::post('/status', 'status')->name('status');
    });

    Route::prefix('company')->name('company.')->controller(CompanyController::class)->group(function (): void {
        Route::get('/index', 'index')->name('index');
        Route::get('/get_data', 'get_data')->name('get_data');
        Route::post('/store', 'store')->name('store');
        Route::post('/update/{id}', 'update')->name('update');
        Route::get('/delete/{id}', 'delete')->name('delete');
        Route::post('/status', 'status')->name('status');
    });

    Route::prefix('product')->name('product.')->controller(ProductController::class)->group(function (): void {
        Route::get('/index', 'index')->name('index');
        Route::get('/get_data', 'get_data')->name('get_data');
        Route::post('/store', 'store')->name('store');
        Route::post('/update/{id}', 'update')->name('update');
        Route::get('/delete/{id}', 'delete')->name('delete');
        Route::post('/status', 'status')->name('status');
    });

    Route::prefix('product-variant')->name('product_variant.')->controller(ProductVariantController::class)->group(function (): void {
        Route::get('/index', 'index')->name('index');
        Route::get('/get_data', 'get_data')->name('get_data');
        Route::post('/store', 'store')->name('store');
        Route::post('/update/{id}', 'update')->name('update');
        Route::get('/delete/{id}', 'delete')->name('delete');
        Route::post('/status', 'status')->name('status');
    });

    Route::prefix('product-variant-color')->name('product_variant_color.')->controller(ProductVariantColorController::class)->group(function (): void {
        Route::get('/index', 'index')->name('index');
        Route::get('/get_data', 'get_data')->name('get_data');
        Route::post('/store', 'store')->name('store');
        Route::post('/update/{id}', 'update')->name('update');
        Route::get('/delete/{id}', 'delete')->name('delete');
        Route::post('/status', 'status')->name('status');
    });

    Route::prefix('plaza')->name('plaza.')->controller(PlazaController::class)->group(function (): void {
        Route::get('/index', 'index')->name('index');
        Route::get('/get_data', 'get_data')->name('get_data');
        Route::post('/store', 'store')->name('store');
        Route::post('/update/{id}', 'update')->name('update');
        Route::get('/delete/{id}', 'delete')->name('delete');
        Route::post('/status', 'status')->name('status');
    });
});
