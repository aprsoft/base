<?php

use App\Models\Tenant\User;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

test('la migración tenant conserva IDs y asignaciones del guard anterior', function () {
    $user = User::factory()->create();
    $role = Role::create(['name' => 'Operador legado', 'guard_name' => 'web']);
    $permission = Permission::create(['name' => 'legado.index', 'guard_name' => 'web']);

    DB::table('model_has_roles')->insert([
        'role_id' => $role->id,
        'model_id' => $user->id,
        'model_type' => $user->getMorphClass(),
    ]);
    DB::table('role_has_permissions')->insert([
        'role_id' => $role->id,
        'permission_id' => $permission->id,
    ]);

    $migration = require base_path('database/migrations/tenant/2026_12_19_000002_rename_web_guard_to_tenant.php');
    $migration->up();

    expect(Role::findByName('Operador legado', 'tenant')->id)->toBe($role->id)
        ->and(Permission::findByName('legado.index', 'tenant')->id)->toBe($permission->id);
    expect($user->fresh()->hasRole('Operador legado', 'tenant'))->toBeTrue()
        ->and($user->fresh()->hasPermissionTo('legado.index', 'tenant'))->toBeTrue();
});

test('una colisión de nombres detiene la migración sin fusionar datos', function () {
    Role::create(['name' => 'Duplicado', 'guard_name' => 'web']);
    Role::create(['name' => 'Duplicado', 'guard_name' => 'tenant']);
    $permission = Permission::create(['name' => 'legado.index', 'guard_name' => 'web']);

    $migration = require base_path('database/migrations/tenant/2026_12_19_000002_rename_web_guard_to_tenant.php');
    expect(fn () => $migration->up())->toThrow(RuntimeException::class);

    expect(Role::where('name', 'Duplicado')->count())->toBe(2)
        ->and($permission->fresh()->guard_name)->toBe('web');
});

test('la migración central solamente cambia las etiquetas en la base central', function () {
    $tenantRole = Role::create(['name' => 'Legado', 'guard_name' => 'web']);
    tenancy()->end();
    $centralRole = Role::create(['name' => 'Legado', 'guard_name' => 'web']);
    $migration = require base_path('database/migrations/2026_12_19_000002_rename_web_guard_to_central.php');
    $migration->up();
    expect(Role::findByName('Legado', 'central')->id)->toBe($centralRole->id);

    tenancy()->initialize($this->firstTenant);
    expect(Role::findByName('Legado', 'web')->id)->toBe($tenantRole->id);
});
