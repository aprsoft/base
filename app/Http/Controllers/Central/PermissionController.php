<?php

namespace App\Http\Controllers\Central;

use Spatie\Permission\Models\Permission;

class PermissionController
{
    public function index()
    {
        \App\Support\Users\RoleAdministration::authorize('central');
        return view('central.permission.index', [
            'title' => 'Permisos',
        ]);
    }
 
    public function create()
    {
        \App\Support\Users\RoleAdministration::authorize('central');
        return view('central.permission.create', [
            'title' => 'Crear Permiso',
        ]);
    }

    public function show(string $id)
    {
        \App\Support\Users\RoleAdministration::authorize('central');
        $permission = Permission::query()
            ->where('guard_name', 'central')
            ->with([
                'roles' => fn ($query) => $query->where('guard_name', 'central')->orderBy('name'),
            ])
            ->findOrFail($id);

        return view('central.permission.show', [
            'title' => 'Ver Permiso',
            'permission' => $permission,
        ]);
    }

    public function edit(string $id)
    {
        \App\Support\Users\RoleAdministration::authorize('central');
        $permission = Permission::query()
            ->where('guard_name', 'central')
            ->findOrFail($id);

        return view('central.permission.edit', [
            'title' => 'Editar Permiso',
            'permission' => $permission,
        ]);
    }
}
