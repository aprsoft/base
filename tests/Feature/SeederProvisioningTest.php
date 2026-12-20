<?php

use App\Models\Tenant\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\Tenant\TenantDatabaseSeeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

uses(Tests\TenantTestCase::class);

test('los catálogos se inicializan sin usuarios ni tarifas particulares y se pueden repetir', function () {
    $this->seed(TenantDatabaseSeeder::class);
    $counts = [];
    foreach (['regions', 'provinces', 'communes', 'cities', 'typedocuments', 'taxes', 'services'] as $table) {
        $counts[$table] = DB::table($table)->count();
        expect($counts[$table])->toBeGreaterThan(0);
    }

    expect(User::count())->toBe(0);
    expect(DB::table('companies')->count())->toBe(0);
    expect(DB::table('customers')->count())->toBe(0);
    expect(DB::table('services')->whereNotNull('valor')->count())->toBe(0);
    expect(DB::table('services')->where('id', 1)->value('estado_servicio'))->toBe('NO VIGENTE');

    $admin = Role::findByName('Admin', 'tenant');
    expect($admin->hasPermissionTo('users.create'))->toBeTrue();
    expect($admin->hasPermissionTo('roles.create'))->toBeFalse();
    $admin->givePermissionTo('roles.create');
    $admin->revokePermissionTo('users.create');

    DB::table('services')->where('id', 1)->update(['valor' => 9876]);
    DB::table('typedocuments')->where('id', 18)->delete();

    $this->seed(TenantDatabaseSeeder::class);

    foreach ($counts as $table => $count) {
        expect(DB::table($table)->count())->toBe($count);
    }
    expect(DB::table('services')->where('id', 1)->value('valor'))->toBe(9876);
    $admin = Role::findByName('Admin', 'tenant');
    expect($admin->hasPermissionTo('roles.create'))->toBeTrue();
    expect($admin->hasPermissionTo('users.create'))->toBeFalse();

    expect(fn () => $this->seed(DatabaseSeeder::class))->toThrow(LogicException::class);

    $second = $this->createTestTenant('second');
    tenancy()->initialize($second);
    $this->seed(TenantDatabaseSeeder::class);

    expect(DB::table('services')->where('id', 1)->value('valor'))->toBeNull();
    expect(Role::findByName('Admin', 'tenant')->hasPermissionTo('roles.create'))->toBeFalse();
});

test('los seeders centrales no inicializan datos de tenant', function () {
    tenancy()->end();

    expect(\Illuminate\Support\Facades\Schema::hasTable('users'))->toBeTrue()
        ->and(\Illuminate\Support\Facades\Schema::hasTable('password_reset_tokens'))->toBeTrue()
        ->and(\Illuminate\Support\Facades\Schema::hasTable('central_users'))->toBeFalse()
        ->and(\Illuminate\Support\Facades\Schema::hasTable('central_password_reset_tokens'))->toBeFalse();

    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    expect(Role::where('guard_name', 'central')->count())->toBe(2);
    expect(\App\Models\Central\User::count())->toBe(0);

    $superAdmin = Role::findByName('SuperAdmin', 'central');
    foreach (['central.tenants.view', 'central.tenants.manage', 'central.tenants.destroy', 'central.users.manage'] as $permission) {
        expect($superAdmin->hasPermissionTo($permission, 'central'))->toBeTrue();
    }

    $admin = Role::findByName('Admin', 'central');
    expect($admin->hasPermissionTo('central.tenants.view', 'central'))->toBeTrue()
        ->and($admin->hasPermissionTo('central.tenants.manage', 'central'))->toBeFalse()
        ->and($admin->hasPermissionTo('central.tenants.destroy', 'central'))->toBeFalse()
        ->and($admin->hasPermissionTo('central.users.manage', 'central'))->toBeFalse();

    // Comprobar también las políticas, no solo los registros de Spatie.
    $adminUser = \App\Models\Central\User::factory()->create()->assignRole('Admin');
    $gate = \Illuminate\Support\Facades\Gate::forUser($adminUser);
    expect($gate->allows('viewAny', \App\Models\Central\Tenant::class))->toBeTrue()
        ->and($gate->allows('manage', \App\Models\Central\Tenant::class))->toBeFalse()
        ->and($gate->allows('forceDelete', \App\Models\Central\Tenant::class))->toBeFalse()
        ->and($gate->allows('manage', \App\Models\Central\User::class))->toBeFalse();

    // Un seeder repetido no restituye los permisos revocados manualmente.
    $admin->revokePermissionTo('central.tenants.view');
    $this->seed(DatabaseSeeder::class);
    expect(Role::findByName('Admin', 'central')->hasPermissionTo('central.tenants.view', 'central'))->toBeFalse();
    expect(fn () => $this->seed(TenantDatabaseSeeder::class))->toThrow(LogicException::class);
});

test('el seeder de cuentas centrales se rechaza fuera del entorno local', function () {
    tenancy()->end();

    expect(fn () => (new \Database\Seeders\Central\UserSeeder())->run())
        ->toThrow(LogicException::class);

    expect(\App\Models\Central\User::count())->toBe(0);
});

test('el seeder local crea las cuentas centrales una vez, sin restaurar ni sobrescribir usuarios', function () {
    tenancy()->end();
    $originalEnvironment = app()->environment();
    app()->instance('env', 'local');

    try {
        $superPassword = \Illuminate\Support\Str::random(32);
        $adminPassword = \Illuminate\Support\Str::random(32);

        $this->artisan('db:seed')
            ->expectsQuestion('Contraseña local para admin@aprsoft.cl (mínimo 12 caracteres)', $superPassword)
            ->expectsQuestion('Confirmar contraseña para admin@aprsoft.cl', $superPassword)
            ->expectsQuestion('Contraseña local para admin.central@aprsoft.cl (mínimo 12 caracteres)', $adminPassword)
            ->expectsQuestion('Confirmar contraseña para admin.central@aprsoft.cl', $adminPassword)
            ->assertSuccessful();

        $superAdmin = \App\Models\Central\User::where('email', 'admin@aprsoft.cl')->firstOrFail();
        $admin = \App\Models\Central\User::where('email', 'admin.central@aprsoft.cl')->firstOrFail();

        expect($superAdmin->hasRole('SuperAdmin', 'central'))->toBeTrue()
            ->and($admin->hasRole('Admin', 'central'))->toBeTrue();
        expect(\Illuminate\Support\Facades\Hash::check($superPassword, $superAdmin->password))->toBeTrue()
            ->and(\Illuminate\Support\Facades\Hash::check($adminPassword, $admin->password))->toBeTrue();

        $superHash = $superAdmin->password;
        $adminHash = $admin->password;
        $admin->delete();

        $this->artisan('db:seed')->assertSuccessful();

        expect(\App\Models\Central\User::withTrashed()->count())->toBe(2);
        expect($superAdmin->fresh()->password)->toBe($superHash);
        $suspended = \App\Models\Central\User::withTrashed()->findOrFail($admin->id);
        expect($suspended->trashed())->toBeTrue()
            ->and($suspended->password)->toBe($adminHash);
    } finally {
        app()->instance('env', $originalEnvironment);
    }
});
