<?php

namespace Database\Seeders\Central;

use App\Models\User;
use Illuminate\Database\Seeder;

class CentralDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (tenant() !== null) {
            throw new \LogicException('CentralDatabaseSeeder requiere el contexto central.');
        }

        $this->call(RolePermissionSeeder::class);


        User::factory()->create([            
            'name' => 'SuperAdministrador',            
            'email' => 'superadmin@aprsoft.cl',
        ])->assignRole('SuperAdmin');

        User::factory()->create([            
            'name' => 'Administrador',            
            'email' => 'admin@aprsoft.cl',
        ])->assignRole('Admin');
    }
}
