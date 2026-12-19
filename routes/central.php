<?php

use Illuminate\Support\Facades\Route;

// La aplicación existente permanece en central hasta completar las migraciones,
// autenticación y aislamiento de los tenants. Se conservan sus nombres de rutas.
Route::domain(config('tenancy.central_domains')[0])->group(base_path('routes/web.php'));
