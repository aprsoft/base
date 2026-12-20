<?php

use App\Http\Controllers\Central\DashboardController;
use App\Http\Controllers\Central\ErrorController;
use App\Http\Controllers\Central\PermissionController;
use App\Http\Controllers\Central\RoleController;
use App\Http\Controllers\Central\TenantController;
use App\Http\Controllers\Central\UserController;
use Illuminate\Support\Facades\Route;

Route::domain(config('tenancy.central_domains')[0])->group(function () {
    Route::get('/', fn () => redirect()->route('central.login'))->name('central.home');

    Route::prefix('central')->name('central.')->group(function () {
        require __DIR__.'/auth.php';
        
        Route::middleware('auth:central')->group(function () {
            Route::get('/', fn () => redirect()->route('central.dashboard'));
            Route::get('dashboard', DashboardController::class)->name('dashboard');
            Route::get('tenants/listado/{status?}', [TenantController::class, 'index'])->name('tenants.index');
            Route::get('tenants/create', [TenantController::class, 'create'])->name('tenants.create');
            Route::get('tenants/{tenant}/edit', [TenantController::class, 'edit'])->name('tenants.edit');
            Route::get('tenants/{tenant}', [TenantController::class, 'show'])->withTrashed()->name('tenants.show');
            Route::patch('tenants/{tenant}/suspend',[TenantController::class,'suspend'])->name('tenants.suspend');
            Route::patch('tenants/{tenant}/restore',[TenantController::class,'restore'])->name('tenants.restore');
            Route::delete('tenants/{tenant}',[TenantController::class,'destroy'])->name('tenants.destroy');
            Route::get('users', [UserController::class, 'index'])->name('users.index');
            Route::get('users/create', [UserController::class, 'create'])->name('users.create');
            Route::get('users/{user}/edit', [UserController::class, 'edit'])->withTrashed()->name('users.edit');
            Route::get('users/{user}', [UserController::class, 'show'])->withTrashed()->name('users.show');

            Route::get('roles', [RoleController::class, 'index'])->name('roles.index');
            Route::get('roles/create', [RoleController::class, 'create'])->name('roles.create');
            Route::get('roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
            Route::get('roles/{role}', [RoleController::class, 'show'])->name('roles.show');

            Route::get('permissions', [PermissionController::class, 'index'])->name('permissions.index');
            Route::get('permissions/create', [PermissionController::class, 'create'])->name('permissions.create');
            Route::get('permissions/{permission}/edit', [PermissionController::class, 'edit'])->name('permissions.edit');
            Route::get('permissions/{permission}', [PermissionController::class, 'show'])->name('permissions.show');

            Route::get('errors', [ErrorController::class, 'index'])->name('errors.index');
            Route::get('errors/{errorLog}', [ErrorController::class, 'show'])->name('errors.show');
        });
    });
});
