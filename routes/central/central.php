<?php

use App\Http\Controllers\Central\TenantController;
use App\Http\Controllers\Central\UserController;
use Illuminate\Support\Facades\Route;

Route::domain(config('tenancy.central_domains')[0])->group(function () {
    Route::get('/', fn () => redirect()->route('central.login'))->name('central.home');

    Route::prefix('central')->name('central.')->group(function () {
        require __DIR__.'/auth.php';
        
        Route::middleware('auth:central')->group(function () {
            Route::get('/',[TenantController::class,'index'])->name('dashboard');
            Route::get('tenants/listado/{status?}', [TenantController::class, 'index'])->name('tenants.index');
            Route::get('tenants/create', [TenantController::class, 'create'])->name('tenants.create');
            Route::get('tenants/{tenant}/edit', [TenantController::class, 'edit'])->name('tenants.edit');
            Route::get('tenants/{tenant}', [TenantController::class, 'show'])->withTrashed()->name('tenants.show');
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
