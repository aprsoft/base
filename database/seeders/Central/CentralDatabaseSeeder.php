<?php

namespace Database\Seeders\Central;

use App\Models\Central\User;
use Illuminate\Database\Seeder;

class CentralDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (tenant() !== null) {
            throw new \LogicException('CentralDatabaseSeeder requiere el contexto central.');
        }

        $this->call(RolePermissionSeeder::class);

        $users = [
            ['name' => 'SuperAdministrador', 'email' => 'superadmin@aprsoft.cl', 'role' => 'SuperAdmin'],
            ['name' => 'Administrador', 'email' => 'admin@aprsoft.cl', 'role' => 'Operator'],
        ];

        foreach ($users as $attributes) {
            if (User::withTrashed()->where('email', $attributes['email'])->exists()) {
                continue;
            }

            $password = $this->command?->secret(
                'Contraseña inicial para '.$attributes['email'].' (mínimo 12 caracteres)',
                false,
            );

            if (! is_string($password) || mb_strlen($password) < 12) {
                throw new \RuntimeException('Se requiere una contraseña inicial de al menos 12 caracteres. Ejecuta el seeder en una terminal interactiva.');
            }

            (new User())->getConnection()->transaction(function () use ($attributes, $password): void {
                $user = User::withTrashed()->firstOrCreate(
                    ['email' => $attributes['email']],
                    ['name' => $attributes['name'], 'password' => $password],
                );

                if ($user->wasRecentlyCreated) {
                    $user->assignRole($attributes['role']);
                }
            });
        }
    }
}
