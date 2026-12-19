<?php

use App\Http\Controllers\Central\Auth\LoginController;
use App\Http\Controllers\Central\Auth\NewPasswordController;
use App\Http\Controllers\Central\Auth\PasswordResetLinkController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest:central')->group(function () {
    Route::get('login', [LoginController::class, 'login'])->name('login');
    Route::post('login', [LoginController::class, 'authenticate'])->middleware('throttle:5,1')->name('authenticate');
    Route::get('forgot-password', [PasswordResetLinkController::class, 'forgot'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'sendReset'])->middleware('throttle:5,1')->name('password.email');
    Route::get('reset-password/{token}', [NewPasswordController::class, 'reset'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'updatePassword'])->middleware('throttle:5,1')->name('password.update');
});

Route::post('logout', [LoginController::class, 'logout'])->middleware('auth:central')->name('logout');
