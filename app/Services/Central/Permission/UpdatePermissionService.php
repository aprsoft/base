<?php

namespace App\Services\Central\Permission;

use DomainException;
use Spatie\Permission\Models\Permission;

class UpdatePermissionService
{
    public function update(int $id, string $name): string
    {
        \App\Support\Users\RoleAdministration::authorize('central');
        $permission = Permission::query()
            ->where('guard_name', 'central')
            ->find($id);

        if (! $permission) {
            throw new DomainException(
                'El permiso no existe o ya no está disponible.'
            );
        }

        if (in_array($permission->name, ['central.tenants.view', 'central.tenants.manage', 'central.tenants.destroy', 'central.users.manage'], true) && $name !== $permission->name) {
            throw new DomainException('Este permiso pertenece al sistema y debe conservarse.');
        }

        $permission->update([
            'name' => $name,
        ]);

        return $permission->name;
    }
}
