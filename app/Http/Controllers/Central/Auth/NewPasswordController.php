<?php

namespace App\Http\Controllers\Central\Auth;

use App\Models\Central\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

class NewPasswordController
{
    public function reset(Request $request, string $token)
    {
        return view('central.auth.form', ['mode' => 'reset', 'token' => $token, 'email' => $request->query('email')]);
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
