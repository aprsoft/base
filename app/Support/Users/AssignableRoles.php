<?php

declare(strict_types=1);

namespace App\Support\Users;

use App\Models\Central\User;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\Models\Role;

final class AssignableRoles
{
    public static function forGuard(string $guard): Collection
    {
        abort_unless($guard === 'central' && tenant() === null, 403);
        $actor = auth('central')->user();
        abort_unless($actor instanceof User && ! $actor->trashed(), 403);

        $roles = Role::query()
            ->where('guard_name', 'central')
            ->with('permissions')
            ->orderBy('name')
            ->get();

        if ($actor->hasRole('SuperAdmin', 'central')) {
            return $roles;
        }

        $allowed = $actor->getAllPermissions()->where('guard_name', 'central')->pluck('name');

        return $roles->filter(
            fn (Role $role) => $role->name !== 'SuperAdmin'
                && $role->permissions->every(
                    fn ($permission) => $permission->guard_name === 'central' && $allowed->containsStrict($permission->name)
                )
        )->values();
    }
}
