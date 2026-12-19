<?php

namespace App\Policies\Central;

use App\Models\Central\User;

class TenantPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->can('central.tenants.view');
    }

    public function manage(User $actor): bool
    {
        return $actor->can('central.tenants.manage');
    }

    public function forceDelete(User $actor): bool
    {
        return $actor->can('central.tenants.destroy');
    }
}
