<?php

namespace App\Http\Controllers\Central;

use App\Models\Central\User;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
   
    public function index()
    {
        Gate::forUser(auth('central')->user())->authorize('viewAny', User::class);
        return view('central.users.index',['title'=>'Usuarios']);
    }

    public function show(User $user)
    {
        Gate::forUser(auth('central')->user())->authorize('view', $user);
        abort_if((int) $user->getKey() === 1, 404);
        return view('central.users.show',['title'=>'Mostrar Usuario','user'=> $user]);
    }

    public function create()
    {
        Gate::forUser(auth('central')->user())->authorize('create', User::class);
        return view('central.users.create',['title'=>'Crear Usuario']);
    }
  
    public function edit(User $user)
    {
        Gate::forUser(auth('central')->user())->authorize('manage', $user);
        abort_if((int) $user->getKey() === 1, 404);
        return  view('central.users.edit',['title'=>'Editar Usuario','user'=>$user]);
    }

}
