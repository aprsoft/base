<?php

use App\Livewire\Central\User\UserCreate;
use App\Livewire\Central\Role\RoleTable;
use App\Livewire\Central\Permission\PermissionTable;
use App\Models\Central\ErrorLog;
use App\Models\Central\User;
use App\Notifications\CentralResetPassword;
use Database\Seeders\Central\RolePermissionSeeder;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    tenancy()->end();
    URL::forceRootUrl('http://'.config('tenancy.central_domains')[0]);
    $this->withoutVite();
    $this->seed(RolePermissionSeeder::class);
    $this->superAdmin = User::create([
        'name' => 'Principal', 'email' => 'principal@example.test', 'password' => 'test-password',
    ])->assignRole('SuperAdmin');
    $this->operator = User::create([
        'name' => 'Consulta', 'email' => 'consulta@example.test', 'password' => 'test-password',
    ])->assignRole('Admin');
});

test('el panel original de superadmin y sus vistas tienen rutas válidas', function () {
    $this->actingAs($this->superAdmin, 'central');
    $role = Role::findByName('Admin', 'central');
    $permission = Permission::findByName('central.tenants.view', 'central');
    $error = ErrorLog::create(['message' => 'Error de prueba']);

    $this->get(route('central.dashboard'))->assertOk()
        ->assertSee('Inicio')->assertSee('Inquilinos')->assertSee('Usuarios')
        ->assertSee('Roles')->assertSee('Permisos')->assertSee('Errores');

    foreach ([
        route('central.users.index'), route('central.users.create'),
        route('central.users.show', $this->operator), route('central.users.edit', $this->operator),
        route('central.roles.index'), route('central.roles.create'),
        route('central.roles.show', $role), route('central.roles.edit', $role),
        route('central.permissions.index'), route('central.permissions.create'),
        route('central.permissions.show', $permission), route('central.permissions.edit', $permission),
        route('central.errors.index'), route('central.errors.show', $error),
    ] as $url) {
        $this->get($url)->assertOk();
    }
});

test('admin de consulta no tiene acceso a la administración central reservada', function () {
    $this->actingAs($this->operator, 'central');
    foreach (['central.users.index', 'central.users.create', 'central.roles.index',
        'central.roles.create', 'central.permissions.index', 'central.permissions.create',
        'central.errors.index'] as $name) {
        $this->get(route($name))->assertForbidden();
    }

    Livewire::test(UserCreate::class)->assertForbidden();
    Livewire::test(RoleTable::class)->assertForbidden();
    Livewire::test(PermissionTable::class)->assertForbidden();
});

test('crear usuario central conserva el formulario original y utiliza el broker central', function () {
    Notification::fake();
    $this->actingAs($this->superAdmin, 'central');

    Livewire::test(UserCreate::class)
        ->set('name', 'Nuevo usuario')
        ->set('email', 'nuevo@example.test')
        ->set('roleIds', [Role::findByName('Admin', 'central')->id])
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect(route('central.users.index'));

    $created = User::where('email', 'nuevo@example.test')->firstOrFail();
    expect($created->hasRole('Admin', 'central'))->toBeTrue();
    Notification::assertSentTo($created, CentralResetPassword::class);
});
