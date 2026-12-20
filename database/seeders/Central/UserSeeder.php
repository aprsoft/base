<?php

namespace Database\Seeders\Central;

use App\Models\Central\User;
use Illuminate\Database\Seeder;
// use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            // 'name' => 'SuperAdmin',
            'email' => 'SuperAdmin@aprsoft.cl',
        ])->assignRole('SuperAdmin');

        User::factory()->create([
            // 'name' => 'Admin',
            'email' => 'admin@aprsoft.cl',
        ])->assignRole('Admin');
    }
}
