<?php

declare(strict_types=1);

namespace App\Livewire\Tenant\User;

use App\Models\Tenant\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Locked;
use Livewire\Component;

class ShowUser extends Component
{
    #[Locked]
    public int $userId;

    public function mount(User $user): void
    {
        Gate::authorize('view', $user);
        $this->userId = (int) $user->getKey();
    }

    public function render(): View
    {
        $user = User::withTrashed()->with('roles')->findOrFail($this->userId);
        Gate::authorize('view', $user);

        return view('livewire.tenant.user.show-user', [
            'user' => $user,
            'isSuperAdminTarget' => $user->hasRole('SuperAdmin', 'tenant'),
            'roles' => $user->roles->where('guard_name', 'tenant')->sortBy('name'),
        ]);
    }
}
