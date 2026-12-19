<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;

use App\Models\Tenant\User;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', User::class);
        return view('tenant.users.index', ['title' => 'Usuarios']);
    }

    public function show(User $user)
    {
        Gate::authorize('view', $user);
        return view('tenant.users.show', ['title' => 'Mostrar usuario', 'user' => $user]);
    }

    public function create()
    {
        Gate::authorize('create', User::class);
        return view('tenant.users.create', ['title' => 'Crear Usuario']);
    }

    public function edit(User $user)
    {
        Gate::authorize('manage', $user);
        return view('tenant.users.edit', compact('user'));
    }
}