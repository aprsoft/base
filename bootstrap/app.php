<?php

use App\Http\Middleware\EnsureWebContext;
use App\Services\ErrorLog\ErrorLogger;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Stancl\Tenancy\Exceptions\TenantCouldNotBeIdentifiedOnDomainException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/central/central.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(prepend: [EnsureWebContext::class]);
        $middleware->group('universal', []);
        $middleware->redirectGuestsTo(fn (\Illuminate\Http\Request $request) => tenant() ? route('login') : route('central.login'));
        $middleware->redirectUsersTo(fn (\Illuminate\Http\Request $request) => tenant() ? route('dashboard') : route('central.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->render(function (TenantCouldNotBeIdentifiedOnDomainException $exception) {
            return response('Tenant no encontrado.', 404);
        });

        // Evita registrar varias veces la misma instancia
        // de una excepción.
        $exceptions->dontReportDuplicates();

        // Registro automático de excepciones reportables
        // en la tabla error_logs mediante ErrorLogger.
        $exceptions->report(function (Throwable $exception): void {
            app(ErrorLogger::class)->persist($exception);
        });

        // Laravel continúa registrando la excepción  
        // mediante sus canales de logging configurados.

    })->create();
