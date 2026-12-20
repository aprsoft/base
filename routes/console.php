<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Artisan::command('central:admin', function () {
    if (tenant() !== null) {
        $this->error('Este comando solo admite el contexto central.');
        return 1;
    }
    $name = $this->ask('Nombre');
    $email = $this->ask('Correo');
    $password = $this->secret('Contraseña (mínimo 12 caracteres)');
    $confirmation = $this->secret('Confirmar contraseña');
    $validator = \Illuminate\Support\Facades\Validator::make(
        compact('name','email','password') + ['password_confirmation' => $confirmation],
        ['name' => 'required|string|max:150','email' => ['required', 'email', 'max:255', \Illuminate\Validation\Rule::unique(\App\Models\Central\User::class, 'email')],
            'password' => 'required|string|min:12|confirmed']
    );
    if ($validator->fails()) {
        $this->error($validator->errors()->first());
        return 1;
    }
    (new \Database\Seeders\Central\RolePermissionSeeder())->run();
    \App\Models\Central\User::create(compact('name','email','password'))->assignRole('SuperAdmin');
    $this->info('Administrador central creado.');
    return 0;
})->purpose('Crear un administrador central con contraseña interactiva');
