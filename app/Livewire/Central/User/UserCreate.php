<?php

namespace App\Livewire\Central\User;

use App\Models\Central\User;
use App\Support\Users\AssignableRoles;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Spatie\Permission\Models\Role;
use Throwable;

class UserCreate extends Component
{
    public string $name = '';
    public string $email = '';
    public array $roleIds = [];

    public function boot(): void
    {
        abort_unless(tenant() === null && auth('central')->user() instanceof User, 403);
        Gate::forUser(auth('central')->user())->authorize('create', User::class);
    }

    private function assignableRoles(): Collection
    {
        return AssignableRoles::forGuard('central');
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique(User::class, 'email')],
            'roleIds' => ['required', 'array', 'min:1'],
            'roleIds.*' => ['integer', 'distinct', Rule::in($this->assignableRoles()->modelKeys())],
        ];
    }

    public function removeRole(int $roleId): void
    {
        $this->roleIds = array_values(array_filter(
            $this->roleIds,
            fn ($id) => (int) $id !== $roleId
        ));
    }

    public function save()
    {
        Gate::forUser(auth('central')->user())->authorize('create', User::class);
        $this->name = trim($this->name);
        $this->email = Str::lower(trim($this->email));
        $validated = $this->validate();

        try {
            $user = DB::connection(config('tenancy.database.central_connection'))->transaction(function () use ($validated) {
                Gate::forUser(auth('central')->user())->authorize('create', User::class);
                $roles = $this->assignableRoles()->whereIn('id', $validated['roleIds']);

                if ($roles->count() !== count($validated['roleIds'])) {
                    throw ValidationException::withMessages(['roleIds' => 'Los roles seleccionados ya no están disponibles.']);
                }

                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => Str::random(64),
                ]);

                $user->syncRoles($roles);

                return $user;
            });
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            report($exception);
            $this->addError('form', 'Ocurrió un error al crear el usuario.');
            return;
        }

        try {
            $status = Password::broker('central_users')->sendResetLink(['email' => $user->email]);

            if ($status === Password::RESET_LINK_SENT) {
                session()->flash('status', 'Usuario creado. Se envió un enlace para establecer su contraseña.');
            } else {
                session()->flash('error', 'Usuario creado. No fue posible enviar el enlace; puede solicitarlo desde el inicio de sesión.');
            }
        } catch (Throwable $exception) {
            report($exception);
            session()->flash('error', 'Usuario creado. No fue posible enviar el enlace; puede solicitarlo desde el inicio de sesión.');
        }

        return redirect()->route('central.users.index');
    }

    public function render()
    {
        $roles = $this->assignableRoles();
        $selectedIds = array_map('intval', $this->roleIds);

        return view('livewire.central.user.user-create', [
            'roles' => $roles,
            'selectedRoles' => $roles->filter(
                fn (Role $role) => in_array((int) $role->id, $selectedIds, true)
            ),
        ]);
    }
}
