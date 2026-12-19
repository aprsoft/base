<?php

namespace App\Http\Controllers\Tenant\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class PasswordController extends Controller
{
    public function edit(Request $request): View
    {
        Gate::authorize('profile.changePassword');
        return view('tenant.auth.settings.password', [
            'user' => $request->user('tenant'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        Gate::authorize('profile.changePassword');
        $validated = $request->validate([
            'current_password' => ['required', 'current_password:tenant'],
            'password' => ['required', Rules\Password::defaults(), 'confirmed'],
        ]);

        $request->user('tenant')->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'password-updated');
    }
}
