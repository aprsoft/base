<?php

namespace App\Http\Controllers\Central\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class PasswordResetLinkController
{
    public function forgot()
    {
        return view('central.auth.form', ['mode' => 'forgot']);
    }

    public function sendReset(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        Password::broker('central_users')->sendResetLink($request->only('email'));
        return back()->with('status', 'Si la cuenta existe, recibirá un enlace.');
    }
}
