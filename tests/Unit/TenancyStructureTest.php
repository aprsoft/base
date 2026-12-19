<?php

use App\Http\Middleware\EnsureWebContext;
use App\Models\Central\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

uses(Tests\TestCase::class);

test('tenancy utiliza el modelo central con base de datos independiente', function () {
    expect(config('tenancy.tenant_model'))->toBe(Tenant::class);
    expect(new Tenant())->toBeInstanceOf(TenantWithDatabase::class);
    expect(Tenant::getCustomColumns())->toContain('deleted_at');
});

test('las rutas centrales y las de negocio quedan separadas', function () {
    $central = config('tenancy.central_domains')[0];

    foreach (['central.login', 'central.dashboard', 'central.users.index'] as $name) {
        expect(Route::getRoutes()->getByName($name)->getDomain())->toBe($central);
    }

    foreach (['login', 'dashboard', 'users.index', 'documents.show'] as $name) {
        $route = Route::getRoutes()->getByName($name);
        expect($route->gatherMiddleware())->toContain(\Stancl\Tenancy\Middleware\InitializeTenancyByDomain::class);
    }
});

test('una petición web de otro dominio sin tenancy se rechaza', function () {
    $central = config('tenancy.central_domains')[0];
    $middleware = new EnsureWebContext();

    expect($middleware->handle(
        Request::create('http://'.$central.'/'),
        fn () => response('ok'),
    )->getStatusCode())->toBe(200);

    $otherHost = $central === 'other.invalid' ? 'another.invalid' : 'other.invalid';

    expect(fn () => $middleware->handle(
        Request::create('http://'.$otherHost.'/'),
        fn () => response('unexpected'),
    ))->toThrow(NotFoundHttpException::class);
});
