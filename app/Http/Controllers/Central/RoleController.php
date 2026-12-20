<?php

namespace App\Http\Controllers\Central;

use Spatie\Permission\Models\Role;

class RoleController
{
    
    public function index()
    {
        \App\Support\Users\RoleAdministration::authorize('central');
        return view('central.role.index', [
            'title' => 'Roles',
        ]);
    }
 
    public function create()
    {
        \App\Support\Users\RoleAdministration::authorize('central');
        return view('central.role.create', [
            'title' => 'Crear Rol',
        ]);
    }
  
    public function show(string $id)
    {
        \App\Support\Users\RoleAdministration::authorize('central');
        $role = Role::query()
            ->where('guard_name', 'central')
            ->with([
                'permissions' => fn ($query) => $query
                    ->where('guard_name', 'central')
                    ->orderBy('name'),
            ])
            ->findOrFail($id);

        return view('central.role.show', [
            'title' => 'Ver Rol',
            'role' => $role,
        ]);
    }
 
    public function edit(string $id)
    {
        \App\Support\Users\RoleAdministration::authorize('central');
        $role = Role::query()
            ->where('guard_name', 'central')
            ->findOrFail($id);

        return view('central.role.edit', [
            'title' => 'Editar Rol',
            'role' => $role,
        ]);
    }  
}
