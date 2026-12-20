<?php

namespace App\Http\Controllers\Central;

use App\Models\Central\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

class UserController
{
    public function index()
    {
        Gate::authorize('manage', User::class);
        return view('central.users', ['users' => User::withTrashed()->with('roles')->paginate(20),
            'roles' => Role::where('guard_name', 'central')->orderBy('name')->pluck('name')]);
    }

    public function store(Request $request)
    {
        Gate::authorize('manage', User::class);
        $data = $request->validate([
            'name' => 'required|string|max:150', 'email' => ['required', 'email', 'max:255', Rule::unique(User::class, 'email')],
            'password' => ['required','confirmed',Password::min(12)],
            'role' => ['required',Rule::in(['SuperAdmin','Admin'])],
        ]);
        $user = User::create(collect($data)->only(['name','email','password'])->all());
        $user->assignRole($data['role']);
        return back()->with('status','Usuario central creado.');
    }

    public function suspend(Request $request, string $user)
    {
        Gate::authorize('manage', User::class);
        $target = User::findOrFail($user);
        abort_if($target->is($request->user('central')), 403);
        $target->delete();
        return back()->with('status','Usuario suspendido.');
    }

    public function restore(string $user)
    {
        Gate::authorize('manage', User::class);
        User::onlyTrashed()->findOrFail($user)->restore();
        return back()->with('status','Usuario restaurado.');
    }
}
