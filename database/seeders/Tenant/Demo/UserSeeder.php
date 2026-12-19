<?php

namespace Database\Seeders\Tenant\Demo;

use App\Models\Tenant\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (tenant() === null || ! app()->environment('local', 'testing')) {
            throw new \LogicException('Las cuentas de demostración requieren un tenant local o de pruebas.');
        }

        foreach (['SuperAdmin', 'Admin', 'Executive'] as $role) {
            $email = strtolower($role).'@demo.example.test';
            $user = User::firstOrCreate(['email' => $email], [
                'name' => 'Demo '.$role,
                'password' => \Illuminate\Support\Str::random(32),
            ]);
            if ($user->wasRecentlyCreated) {
                $user->assignRole($role);
            }
        }
    }
}
