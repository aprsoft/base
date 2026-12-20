<?php

namespace Database\Seeders\Tenant;

use App\Models\Tenant\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $tenantName = tenant('id');

        if ($tenantName === null) {
            throw new \LogicException('UserSeeder requiere un tenant activo.');
        }

        if (! User::withTrashed()->where('email', 'admin@aprsoft.cl')->exists()) {
            User::factory()->create([
                'email' => 'admin@aprsoft.cl',
            ])->assignRole('SuperAdmin');
        }

        if (! User::withTrashed()->where('email', $tenantName.'@aprsoft.cl')->exists()) {
            User::factory()->create([
                'email' => $tenantName.'@aprsoft.cl',
            ])->assignRole('Admin');
        }
    }
}
