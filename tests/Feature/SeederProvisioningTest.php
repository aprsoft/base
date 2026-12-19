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

    $admin = Role::findByName('Admin', 'web');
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
    $admin = Role::findByName('Admin', 'web');
    expect($admin->hasPermissionTo('roles.create'))->toBeTrue();
    expect($admin->hasPermissionTo('users.create'))->toBeFalse();

    expect(fn () => $this->seed(DatabaseSeeder::class))->toThrow(LogicException::class);

    $second = $this->createTestTenant('second');
    tenancy()->initialize($second);
    $this->seed(TenantDatabaseSeeder::class);

    expect(DB::table('services')->where('id', 1)->value('valor'))->toBeNull();
    expect(Role::findByName('Admin', 'web')->hasPermissionTo('roles.create'))->toBeFalse();
});

test('los seeders centrales no inicializan datos de tenant', function () {
    tenancy()->end();

    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    expect(Role::where('guard_name', 'central')->count())->toBe(2);
    expect(\App\Models\Central\User::count())->toBe(0);
    expect(fn () => $this->seed(TenantDatabaseSeeder::class))->toThrow(LogicException::class);
});
