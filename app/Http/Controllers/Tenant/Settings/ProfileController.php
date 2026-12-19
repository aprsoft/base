<?php

namespace App\Http\Controllers\Tenant\Settings;

use App\Http\Controllers\Controller;
use App\Models\Tenant\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        Gate::authorize('profile.view');
        return view('tenant.auth.settings.profile', [
            'user' => $request->user('tenant'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        Gate::authorize('profile.update');
        $user = $request->user('tenant');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($user->id),
            ],
        ]);

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return to_route('settings.profile.edit')->with('status', __('Profile updated successfully'));
    }

    /* Autoeliminación deshabilitada en BASE.
    public function destroy(Request $request): RedirectResponse
    {   
 
        Gate::authorize('profile.delete');
        $user = $request->user('tenant');

        Auth::guard('tenant')->logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home');
    }
    */

}
