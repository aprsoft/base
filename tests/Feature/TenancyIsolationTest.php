<?php

use App\Models\Tenant\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

test('dos tenants con IDs iguales no comparten usuarios ni permisos', function () {
    $first = $this->firstTenant;
    $a = User::factory()->create(['email' => 'a@example.test']);
    $role = Role::create(['name' => 'Operador', 'guard_name' => 'tenant']);
    $permission = Permission::create(['name' => 'only-a', 'guard_name' => 'tenant']);
    $role->givePermissionTo($permission);
    $a->assignRole($role);
    expect($a->hasPermissionTo('only-a'))->toBeTrue();

    $second = $this->createTestTenant('second');
    tenancy()->initialize($second);
    $b = User::factory()->create(['email' => 'b@example.test']);
    expect($b->id)->toBe($a->id);
    expect(User::where('email', 'a@example.test')->exists())->toBeFalse();
    expect(Permission::where('name', 'only-a')->exists())->toBeFalse();
    Permission::create(['name' => 'only-a', 'guard_name' => 'tenant']);
    $b->assignRole(Role::create(['name' => 'Operador', 'guard_name' => 'tenant']));
    expect($b->hasPermissionTo('only-a'))->toBeFalse();

    tenancy()->end();
    tenancy()->initialize($first);
    expect(User::where('email','b@example.test')->exists())->toBeFalse();
    expect(User::findOrFail($a->id)->hasPermissionTo('only-a'))->toBeTrue();
});
