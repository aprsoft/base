<?php

namespace App\Livewire\Central\Role;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class EditRole extends Component
{
    #[\Livewire\Attributes\Locked]
    public int $roleId;

    public string $role = '';

    public array $permissionIds = [];

    public function boot(): void
    {
        \App\Support\Users\RoleAdministration::authorize('central');
    }

    public function mount(int $roleId): void
    {
        \App\Support\Users\RoleAdministration::authorize('central');
        $role = Role::query()
            ->where('guard_name', 'central')
            ->with([
                'permissions' => fn ($query) => $query
                    ->where('guard_name', 'central'),
            ])
            ->findOrFail($roleId);

        $this->roleId = $role->id;
        $this->role = $role->name;

        $this->permissionIds = $role->permissions
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();         
    }

    public function update()
    {
        \App\Support\Users\RoleAdministration::authorize('central');
        $role = Role::query()
            ->where('guard_name', 'central')
            ->findOrFail($this->roleId);

        $this->role = trim($this->role);
        $validated = $this->validate([
            'role' => [
                'required',
                'string',
                'max:255',
                Rule::unique(
                    config('permission.table_names.roles'),
                    'name'
                )
                    ->where(
                        fn ($query) => $query
                            ->where('guard_name', 'central')
                    )
                    ->ignore($role->id),
            ],

            'permissionIds' => [
                'required',
                'array',
                'min:1',
            ],

            'permissionIds.*' => [
                'integer',
                'distinct',
            ],
        ], [
            'role.required' => 'Debes ingresar el nombre del rol.',
            'role.unique' => 'Ya existe un rol con ese nombre.',
            'permissionIds.required' => 'Debes seleccionar al menos un permiso.',
            'permissionIds.min' => 'Debes seleccionar al menos un permiso.',
        ]);

        if (in_array($role->name, ['SuperAdmin', 'Admin'], true) && trim($validated['role']) !== $role->name) {
            $this->addError('role', 'El nombre de este rol del sistema no se puede modificar.');
            return;
        }

        $permissions = Permission::query()
            ->where('guard_name', 'central')
            ->whereIn('id', $validated['permissionIds'])
            ->get();

        if ($permissions->count() !== count($validated['permissionIds'])) {
            $this->addError(
                'permissionIds',
                'Uno o más permisos seleccionados no son válidos.'
            );

            return;
        }

        if ($role->name === 'SuperAdmin' && collect(['central.tenants.view', 'central.tenants.manage', 'central.tenants.destroy', 'central.users.manage'])->diff($permissions->pluck('name'))->isNotEmpty()) {
            $this->addError('permissionIds', 'SuperAdmin debe conservar los permisos centrales del sistema.');
            return;
        }

        DB::transaction(function () use ($role, $validated, $permissions): void {
            $role->update([
                'name' => trim($validated['role']),
            ]);

            $role->syncPermissions($permissions);
        });

        session()->flash('status', 'Rol actualizado correctamente.');

        return redirect()->route('central.roles.index');
    }

    public function render()
    {
        \App\Support\Users\RoleAdministration::authorize('central');
        $permissions = Permission::query()
            ->where('guard_name', 'central')
            ->orderBy('name')
            ->get(['id', 'name']);

        $selectedPermissions = $permissions
            ->filter(
                fn (Permission $permission) => in_array(
                    (int) $permission->id,
                    $this->permissionIds,
                    true
                )
            )
            ->values();

        return view('livewire.central.role.edit-role', [
            'permissions' => $permissions,
            'selectedPermissions' => $selectedPermissions,
        ]);
    }
}
