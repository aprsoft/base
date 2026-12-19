<?php

namespace Database\Seeders\Central;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        if (tenant() !== null) {
            throw new \LogicException('El seeder central no se ejecuta en tenants.');
        }

        $registrar = app(PermissionRegistrar::class);
        $registrar->forgetCachedPermissions();

        DB::transaction(function () use ($registrar): void {
            $permissions = ['central.tenants.view', 'central.tenants.manage', 'central.tenants.destroy', 'central.users.manage'];
            foreach ($permissions as $permission) {
                Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'central']);
            }

            $registrar->forgetCachedPermissions();
            $superAdmin = Role::firstOrCreate(['name' => 'SuperAdmin', 'guard_name' => 'central']);
            $operator = Role::firstOrCreate(['name' => 'Operator', 'guard_name' => 'central']);

            // Los roles existentes pueden tener asignaciones personalizadas.
            if ($superAdmin->wasRecentlyCreated) {
                $superAdmin->givePermissionTo($permissions);
            }
            if ($operator->wasRecentlyCreated) {
                $operator->givePermissionTo('central.tenants.view');
            }
        });

        $registrar->forgetCachedPermissions();
    }
}
