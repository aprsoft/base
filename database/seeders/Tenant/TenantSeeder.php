<?php

namespace Database\Seeders\Tenant;

use Illuminate\Database\Seeder;

class TenantSeeder extends Seeder
{
    public function run(): void
    {
        if (tenant() === null) {
            throw new \LogicException('TenantSeeder requiere un tenant activo.');
        }

        $this->call([AdminRolePermissionSeeder::class, ExecutiveRolePermissionSeeder::class]);

        if (\Illuminate\Support\Facades\DB::table('typedocuments')->doesntExist()) {
            $this->call(TypedocumentSeeder::class);
        }

        // Las empresas, credenciales DTE y cuentas de demostración no se copian.
    }
}
