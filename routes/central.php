<?php

use App\Http\Controllers\Central\AuthController;
use App\Http\Controllers\Central\TenantController;
use App\Http\Controllers\Central\UserController;
use Illuminate\Support\Facades\Route;

Route::domain(config('tenancy.central_domains')[0])->group(function () {
    Route::get('/', fn () => redirect()->route('central.login'))->name('central.home');

    Route::prefix('central')->name('central.')->group(function () {
        Route::middleware('guest:central')->controller(AuthController::class)->group(function () {
            Route::get('login','login')->name('login');
            Route::post('login','authenticate')->middleware('throttle:5,1')->name('authenticate');
            Route::get('forgot-password','forgot')->name('password.request');
            Route::post('forgot-password','sendReset')->middleware('throttle:5,1')->name('password.email');
            Route::get('reset-password/{token}','reset')->name('password.reset');
            Route::post('reset-password','updatePassword')->middleware('throttle:5,1')->name('password.update');
        });
        Route::middleware('auth:central')->group(function () {
            Route::post('logout',[AuthController::class,'logout'])->name('logout');
            Route::get('/',[TenantController::class,'index'])->name('dashboard');
            Route::post('tenants',[TenantController::class,'store'])->name('tenants.store');
            Route::patch('tenants/{tenant}/suspend',[TenantController::class,'suspend'])->name('tenants.suspend');
            Route::patch('tenants/{tenant}/restore',[TenantController::class,'restore'])->name('tenants.restore');
            Route::delete('tenants/{tenant}',[TenantController::class,'destroy'])->name('tenants.destroy');
            Route::get('users',[UserController::class,'index'])->name('users.index');
            Route::post('users',[UserController::class,'store'])->name('users.store');
            Route::patch('users/{user}/suspend',[UserController::class,'suspend'])->name('users.suspend');
            Route::patch('users/{user}/restore',[UserController::class,'restore'])->name('users.restore');
        });
    });
});
