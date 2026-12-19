<?php

namespace Database\Seeders\Central;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class CentralRolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        if (tenant() !== null) {
            throw new \LogicException('El seeder central no se ejecuta en tenants.');
        }
        $permissions = ['central.tenants.view','central.tenants.manage','central.tenants.destroy','central.users.manage'];
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'central']);
        }
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        Role::firstOrCreate(['name' => 'SuperAdmin', 'guard_name' => 'central'])->syncPermissions($permissions);
        Role::firstOrCreate(['name' => 'Operator', 'guard_name' => 'central'])->syncPermissions(['central.tenants.view']);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
