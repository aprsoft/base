<?php

namespace App\Http\Controllers\Central;

use App\Models\Central\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;

class AuthController
{
    public function login()
    {
        return view('central.auth', ['mode' => 'login']);
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        if (! Auth::guard('central')->attempt($credentials)) {
            throw ValidationException::withMessages(['email' => __('auth.failed')]);
        }
        $request->session()->regenerate();
        return redirect()->intended(route('central.dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::guard('central')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('central.login');
    }

    public function forgot()
    {
        return view('central.auth', ['mode' => 'forgot']);
    }

    public function sendReset(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        Password::broker('central_users')->sendResetLink($request->only('email'));
        return back()->with('status', 'Si la cuenta existe, recibirá un enlace.');
    }

    public function reset(Request $request, string $token)
    {
        return view('central.auth', ['mode' => 'reset', 'token' => $token, 'email' => $request->query('email')]);
    }

    public function updatePassword(Request $request)
    {
        $request->validate(['email' => 'required|email', 'token' => 'required|string', 'password' => ['required', 'confirmed', PasswordRule::min(12)]]);
        $status = Password::broker('central_users')->reset($request->only('email', 'token', 'password', 'password_confirmation'), function (User $user, string $password) {
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
            event(new PasswordReset($user));
        });
        return $status === Password::PASSWORD_RESET
            ? redirect()->route('central.login')->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }
}
