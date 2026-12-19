<?php

namespace Database\Seeders\Tenant;

use Illuminate\Database\Seeder;

class TenantDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (tenant() === null) {
            throw new \LogicException('TenantDatabaseSeeder requiere un tenant activo.');
        }

        $this->call([
            RolePermissionSeeder::class,
            ChileAdministrativeDivisionsSeeder::class,
            ChileCitiesSeeder::class,
            TypedocumentSeeder::class,
            TaxeSeeder::class,
            ServiceSeeder::class,
        ]);
    }
}
