<?php

namespace Database\Seeders\Central;

use App\Models\Central\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (tenant() !== null || ! app()->environment('local')) {
            throw new \LogicException('UserSeeder central requiere el contexto central y el entorno local.');
        }

        $accounts = [
            ['name' => 'SuperAdmin', 'email' => 'admin@aprsoft.cl', 'role' => 'SuperAdmin'],
            ['name' => 'Admin', 'email' => 'admin.central@aprsoft.cl', 'role' => 'Admin'],
        ];

        $pending = [];

        foreach ($accounts as $account) {
            // No recrear ni reactivar cuentas existentes, incluso suspendidas.
            if (User::withTrashed()->where('email', $account['email'])->exists()) {
                continue;
            }

            if ($this->command === null) {
                throw new \LogicException('Ejecuta el seeder central mediante Artisan para introducir las contraseñas.');
            }

            $email = $account['email'];
            $password = $this->command->secret("Contraseña local para {$email} (mínimo 12 caracteres)", false);
            $confirmation = $this->command->secret("Confirmar contraseña para {$email}", false);

            Validator::make(
                ['password' => $password, 'password_confirmation' => $confirmation],
                ['password' => ['required', 'string', 'min:12', 'confirmed']]
            )->validate();

            $pending[] = $account + ['password' => $password];
        }

        // Crear cada cuenta y su asignación de rol de forma atómica.
        DB::connection(config('tenancy.database.central_connection'))->transaction(function () use ($pending): void {
            foreach ($pending as $account) {
                $user = User::withTrashed()->firstOrCreate(
                    ['email' => $account['email']],
                    ['name' => $account['name'], 'password' => $account['password']]
                );

                if ($user->wasRecentlyCreated) {
                    $user->assignRole(Role::findByName($account['role'], 'central'));
                }
            }
        });
    }
}
