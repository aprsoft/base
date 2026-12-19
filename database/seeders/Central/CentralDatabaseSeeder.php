<?php

namespace Database\Seeders\Central;

use App\Models\Central\User;
use Database\Seeders\Central\UserSeeder;
use Illuminate\Database\Seeder;

class CentralDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (tenant() !== null) {
            throw new \LogicException('CentralDatabaseSeeder requiere el contexto central.');
        }

        $this->call(
            RolePermissionSeeder::class,
            UserSeeder::class,
            
        );

    }
}
