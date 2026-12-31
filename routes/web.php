<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Configuration\CategoryController;
use App\Http\Controllers\Configuration\CityController;
use App\Http\Controllers\HomeController;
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
});
