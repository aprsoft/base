<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\Tenant\TenantSeeder;
use Database\Seeders\Central\CentralRolePermissionSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(tenant() ? TenantSeeder::class : CentralRolePermissionSeeder::class);
    }
}
