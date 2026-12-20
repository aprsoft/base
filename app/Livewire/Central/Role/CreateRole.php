<?php

namespace App\Livewire\Central\Role;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class CreateRole extends Component
{
    public string $role = '';

    public array $permissionIds = [];

    public function boot(): void
    {
        \App\Support\Users\RoleAdministration::authorize('central');
    }

    public function save()
    {
        \App\Support\Users\RoleAdministration::authorize('central');
        $this->role = trim($this->role);
        $validated = $this->validate([
            'role' => [
                'required',
                'string',
                'max:255',
                Rule::unique(
                    config('permission.table_names.roles'),
                    'name'
                )->where(
                    fn ($query) => $query->where('guard_name', 'central')
                ),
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

        DB::transaction(function () use ($validated, $permissions): void {
            $role = Role::create([
                'name' => trim($validated['role']),
                'guard_name' => 'central',
            ]);

            $role->syncPermissions($permissions);
        });

        session()->flash('status', 'Rol creado correctamente.');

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

        return view('livewire.central.role.create-role', [
            'permissions' => $permissions,
            'selectedPermissions' => $selectedPermissions,
        ]);
    }
}
