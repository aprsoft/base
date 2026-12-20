<?php

declare(strict_types=1);

namespace App\Support\Users;

use App\Models\Central\User;

final class RoleAdministration
{
    public static function allows(): bool
    {
        if (tenant() !== null) {
            return false;
        }

        $actor = auth('central')->user();

        return $actor instanceof User && ! $actor->trashed()
            && $actor->hasRole('SuperAdmin', 'central');
    }

    public static function authorize(string $guard): void
    {
        abort_unless($guard === 'central' && self::allows(), 403);
    }
}
