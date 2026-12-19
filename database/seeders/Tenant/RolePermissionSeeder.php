<?php

namespace Database\Seeders\Tenant;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        if (tenant() === null) {
            throw new \LogicException('RolePermissionSeeder requiere un tenant activo.');
        }

        $registrar = app(PermissionRegistrar::class);
        $registrar->forgetCachedPermissions();

        DB::transaction(function () use ($registrar): void {
            $permissions = [
                'users.index',
                'users.create',
                'users.edit',
                'users.destroy',
                'users.suspend',
                'users.restore',
                'roles.index',
                'roles.create',
                'roles.show',
                'roles.edit',
                'roles.destroy',
                'permissions.index',
                'permissions.create',
                'permissions.show',
                'permissions.edit',
                'permissions.destroy',
                'profile.view',
                'profile.update',
                'profile.changePassword',
                'errors.index',
                'errors.show',
            ];
            foreach ($permissions as $permission) {
                Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'tenant']);
            }
            $registrar->forgetCachedPermissions();

            Role::firstOrCreate(['name' => 'SuperAdmin', 'guard_name' => 'tenant']);
            $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'tenant']);
            $executive = Role::firstOrCreate(['name' => 'Executive', 'guard_name' => 'tenant']);

            // Solo los roles recién creados reciben permisos predeterminados.
            if ($admin->wasRecentlyCreated) {
                $admin->givePermissionTo(['users.index', 'users.create', 'users.edit', 'users.destroy', 'users.suspend', 'users.restore', 'profile.view', 'profile.update', 'profile.changePassword']);
            }
            if ($executive->wasRecentlyCreated) {
                $executive->givePermissionTo(['users.index', 'users.create', 'users.edit', 'users.suspend', 'users.restore']);
            }
        });

        $registrar->forgetCachedPermissions();
    }
}
