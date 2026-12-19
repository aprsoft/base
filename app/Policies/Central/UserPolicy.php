<?php

namespace App\Policies\Central;

use App\Models\Central\User;

class UserPolicy
{
    public function manage(User $actor): bool
    {
        return $actor->can('central.users.manage');
    }
}
