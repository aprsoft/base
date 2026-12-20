<?php

declare(strict_types=1);

namespace App\Livewire\Central\User;

use App\Models\Central\User;
use Livewire\Attributes\Locked;
use Livewire\Component;

class UserShow extends Component
{
    #[Locked]
    public int $userId;

   
    public function mount(): void
    {
        // Garantizar contexto central.
        abort_if(tenant() !== null, 404);

        // Verificar autorización.
        abort_unless(auth('central')->user() instanceof User, 403);

        // Obtener el usuario desde la ruta.
        $user = request()->route('user');

        // Verificar que sea un usuario central válido.
        abort_unless($user instanceof User, 404);

        // Proteger al usuario principal (ID 1).
        abort_if((int) $user->getKey() === 1, 404);
        \Illuminate\Support\Facades\Gate::forUser(auth('central')->user())->authorize('view', $user);

        // Guardar identificador protegido por Livewire.
        $this->userId = (int) $user->getKey();
    }


    public function render()
    {
        abort_if($this->userId === 1, 404);
        abort_if(tenant() !== null, 404);
        abort_unless(auth('central')->user() instanceof User, 403);

        $user = User::withTrashed()
            ->with([
                'roles' => fn ($query) => $query
                    ->where('guard_name', 'central')
                    ->orderBy('name'),
            ])
            ->findOrFail($this->userId);

        \Illuminate\Support\Facades\Gate::forUser(auth('central')->user())->authorize('view', $user);

        return view('livewire.central.user.user-show', [
            'user' => $user,
        ]);
    }
}
