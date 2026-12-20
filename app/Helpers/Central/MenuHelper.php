<?php

namespace App\Helpers\Central;

use App\Helpers\Function\IconHelper;
use App\Models\Central\Tenant;
use App\Models\Central\User;

class MenuHelper
{
    public static function getMenuGroups(): array
    {
        $user = auth('central')->user();

        if (! $user) {
            return [];
        }

        $items = [];

        if ($user->can('viewAny', Tenant::class)) {
            $subItems = [
                ['name' => 'Listado', 'path' => route('central.tenants.index', ['status' => 'active'], absolute: false), 'pro' => false],
            ];

            if ($user->can('manage', Tenant::class)) {
                $subItems[] = ['name' => 'Crear Inquilino', 'path' => route('central.tenants.create', absolute: false), 'pro' => false];
            }

            $items[] = ['name' => 'Inquilinos', 'icon' => 'data-base', 'subItems' => $subItems];
        }

        if ($user->can('manage', User::class)) {
            $items[] = ['name' => 'Usuarios', 'icon' => 'users', 'path' => route('central.users.index', absolute: false)];
        }

        return $items ? [['title' => 'Administración', 'items' => $items]] : [];
    }

    public static function getIconSvg($iconName): string
    {
        return IconHelper::get($iconName);
    }
}
