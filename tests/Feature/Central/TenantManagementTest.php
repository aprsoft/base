<?php

use App\Livewire\Central\Tenant\CreateTenant;
use App\Livewire\Central\Tenant\TenantTable;
use App\Models\Central\User;
use Database\Seeders\Central\RolePermissionSeeder;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;

beforeEach(function () {
    tenancy()->end();
    URL::forceRootUrl('http://'.config('tenancy.central_domains')[0]);
    $this->withoutVite();
    $this->seed(RolePermissionSeeder::class);
});

test('el superadmin central puede abrir el listado y el formulario original de tenants', function () {
    $user = User::create(['name' => 'Administrador', 'email' => 'central@example.test', 'password' => 'testing-password'])->assignRole('SuperAdmin');
    $this->actingAs($user, 'central');

    $this->get(route('central.tenants.index', ['status' => 'active']))
        ->assertOk()
        ->assertSeeLivewire(TenantTable::class);

    $this->get(route('central.tenants.create'))
        ->assertOk()
        ->assertSeeLivewire(CreateTenant::class)
        ->assertDontSee('Administrador inicial');
});

test('el admin de consulta no puede crear ni suspender tenants', function () {
    $user = User::create(['name' => 'Consulta', 'email' => 'viewer@example.test', 'password' => 'testing-password'])->assignRole('Admin');
    $this->actingAs($user, 'central');

    $this->get(route('central.tenants.create'))->assertForbidden();

    Livewire::test(TenantTable::class)->call('suspend', $this->firstTenant->id)->assertForbidden();
});

test('un componente central no se ejecuta dentro del contexto tenant', function () {
    tenancy()->initialize($this->firstTenant);

    Livewire::test(TenantTable::class)->assertForbidden();
});

test('la actualización Livewire desde central llega a la autenticación sin identificar un tenant', function () {
    $previous = \Stancl\Tenancy\Middleware\InitializeTenancyByDomain::$onFail;
    \Stancl\Tenancy\Middleware\InitializeTenancyByDomain::$onFail = null;

    try {
        $this->postJson(route('livewire.update'), [], ['X-Livewire' => 'true'])
            ->assertUnauthorized();

        expect(tenant())->toBeNull();
    } finally {
        \Stancl\Tenancy\Middleware\InitializeTenancyByDomain::$onFail = $previous;
    }
});

test('la actualización Livewire rechaza un dominio que no pertenece a un tenant', function () {
    $url = 'http://unregistered.'.config('tenancy.central_domains')[0].'/'.\Illuminate\Support\Facades\Route::getRoutes()->getByName('livewire.update')->uri();

    $this->postJson($url, [], ['X-Livewire' => 'true'])
        ->assertNotFound();
});
