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

    foreach (['central.login', 'central.dashboard', 'central.users.index', 'central.tenants.index', 'central.tenants.create', 'central.tenants.show', 'central.tenants.edit'] as $name) {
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


test('la reorganización conserva los modelos y los tipos polimórficos previos', function () {
    expect(config('auth.providers.tenant_users.model'))->toBe(\App\Models\Tenant\User::class);
    expect(config('auth.defaults.guard'))->toBe('central');
    expect(array_keys(config('auth.guards')))->toBe(['central', 'tenant']);
    expect(config('auth.guards.central.provider'))->toBe('central_users');
    expect(config('auth.guards.tenant.provider'))->toBe('tenant_users');
    expect(config('auth.passwords.central_users.table'))->toBe('password_reset_tokens');
    expect(config('auth.passwords.tenant_users.table'))->toBe('password_reset_tokens');
    expect(config('auth.providers.central_users.model'))->toBe(\App\Models\Central\User::class);
    expect((new \App\Models\Tenant\User)->getMorphClass())->toBe('App\\Models\\User');
    expect(\Illuminate\Database\Eloquent\Relations\Relation::getMorphedModel('App\\Models\\User'))->toBe(\App\Models\Tenant\User::class);
    expect(\App\Models\Tenant\User::factory())->toBeInstanceOf(\Database\Factories\Tenant\UserFactory::class);
});

test('las rutas y vistas resuelven los contextos reorganizados', function () {
    expect(Route::getRoutes()->getByName('central.login')->getControllerClass())->toBe(\App\Http\Controllers\Central\Auth\LoginController::class);
    expect(Route::getRoutes()->getByName('users.index')->getControllerClass())->toBe(\App\Http\Controllers\Tenant\UserController::class);

    foreach (['pages.central.auth.signin', 'pages.central.auth.forgot-password', 'pages.central.auth.reset-password', 'layouts.central.fullscreen-layout', 'layouts.central.app', 'layouts.tenant.app', 'tenant.auth.signin', 'tenant.users.index', 'livewire.tenant.user.create-user', 'tenant.pdf.documents.dte', 'tenant.mail.pdf-document'] as $name) {
        expect(view()->exists($name))->toBeTrue();
    }

    expect(class_exists(\App\Livewire\Tenant\User\CreateUser::class))->toBeTrue();
    expect(class_exists(\App\Policies\Tenant\UserPolicy::class))->toBeTrue();
});

test('las factories de usuarios respetan sus modelos y atributos central y tenant', function () {
    $centralFactory = \App\Models\Central\User::factory();
    $tenantFactory = \App\Models\Tenant\User::factory();

    expect($centralFactory)->toBeInstanceOf(\Database\Factories\Central\UserFactory::class);
    expect($tenantFactory)->toBeInstanceOf(\Database\Factories\Tenant\UserFactory::class);

    $central = $centralFactory->make();
    $tenant = $tenantFactory->make();

    expect($central)->toBeInstanceOf(\App\Models\Central\User::class);
    expect($tenant)->toBeInstanceOf(\App\Models\Tenant\User::class);
    expect($central->getTable())->toBe('users');
    expect($tenant->getTable())->toBe('users');
    expect($central->getAttributes())->not->toHaveKey('email_verified_at');
    expect($tenant->getAttributes())->toHaveKey('email_verified_at');
    expect($central->exists)->toBeFalse();
    expect($tenant->exists)->toBeFalse();
});
