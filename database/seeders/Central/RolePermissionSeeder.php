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
            throw new \LogicException('RolePermissionSeeder central requiere el contexto central.');
        }

        $registrar = app(PermissionRegistrar::class);
        $registrar->forgetCachedPermissions();

        DB::transaction(function () use ($registrar): void {
            $superAdmin = Role::firstOrCreate(['name' => 'SuperAdmin', 'guard_name' => 'central']);
            $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'central']);

            // Capacidades utilizadas por las políticas centrales.
            $permissions = [
                'central.tenants.view',
                'central.tenants.manage',
                'central.tenants.destroy',
                'central.users.manage',
            ];

            $grantInitialView = $admin->wasRecentlyCreated;

            foreach ($permissions as $name) {
                $permission = Permission::firstOrCreate(['name' => $name, 'guard_name' => 'central']);
                if ($name === 'central.tenants.view' && $permission->wasRecentlyCreated) {
                    $grantInitialView = true;
                }
            }

            $registrar->forgetCachedPermissions();
            $superAdmin->givePermissionTo($permissions);

            // En inicialización o transición, Admin consulta tenants.
            // En ejecuciones posteriores se respetan sus asignaciones manuales.
            if ($grantInitialView) {
                $admin->givePermissionTo('central.tenants.view');
            }
        });

        $registrar->forgetCachedPermissions();
    }
}
