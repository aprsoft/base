<?php

namespace App\Helpers\Central;

use App\Helpers\Function\IconHelper;
use App\Models\Central\Tenant;
use App\Models\Central\User;
use App\Support\Users\RoleAdministration;

class MenuHelper
{
    public static function getMenuGroups(): array
    {
        $user = auth('central')->user();

        if (! $user || tenant() !== null) {
            return [];
        }

        $main = [
            ['icon' => 'home', 'name' => 'Inicio', 'path' => route('central.dashboard', absolute: false)],
        ];

        $tenants = [];
        if ($user->can('viewAny', Tenant::class)) {
            $tenants[] = ['name' => 'Listado', 'path' => route('central.tenants.index', ['status' => 'active'], absolute: false), 'pro' => false];
        }
        if ($user->can('manage', Tenant::class)) {
            $tenants[] = ['name' => 'Crear Inquilino', 'path' => route('central.tenants.create', absolute: false), 'pro' => false];
        }
        if ($tenants) {
            $main[] = ['icon' => 'data-base', 'name' => 'Inquilinos', 'subItems' => $tenants];
        }

        $groups = [['title' => 'Menu', 'items' => $main]];
        $users = [];
        if ($user->can('viewAny', User::class)) {
            $users[] = ['name' => 'Listado', 'path' => route('central.users.index', absolute: false), 'pro' => false];
        }
        if ($user->can('create', User::class)) {
            $users[] = ['name' => 'Crear Usuario', 'path' => route('central.users.create', absolute: false), 'pro' => false];
        }
        if ($users) {
            $groups[] = ['title' => 'Administration', 'items' => [
                ['icon' => 'users', 'name' => 'Usuarios', 'subItems' => $users],
            ]];
        }

        if (RoleAdministration::allows()) {
            $groups[] = ['title' => 'Roles y Permisos', 'items' => [
                ['icon' => 'access', 'name' => 'Roles', 'subItems' => [
                    ['name' => 'listado', 'path' => route('central.roles.index', absolute: false), 'pro' => false],
                    ['name' => 'Crear Roles', 'path' => route('central.roles.create', absolute: false), 'pro' => false],
                ]],
                ['icon' => 'access', 'name' => 'Permisos', 'subItems' => [
                    ['name' => 'Listado', 'path' => route('central.permissions.index', absolute: false), 'pro' => false],
                    ['name' => 'Crear Permiso', 'path' => route('central.permissions.create', absolute: false), 'pro' => false],
                ]],
            ]];
            $groups[] = ['title' => 'Soporte', 'items' => [
                ['icon' => 'support', 'name' => 'Errores', 'path' => route('central.errors.index', absolute: false), 'pro' => false],
            ]];
        }

        return $groups;
    }

    public static function getIconSvg($iconName): string
    {
        return IconHelper::get($iconName);
    }
}
