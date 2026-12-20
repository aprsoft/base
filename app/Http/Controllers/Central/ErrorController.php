<?php

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Central\Controller;
use App\Models\Central\ErrorLog;

class ErrorController extends Controller
{
    public function index()
    {
        \App\Support\Users\RoleAdministration::authorize('central');
        return view('central.errors.index');
    }

    public function show(ErrorLog $errorLog)
    {
        \App\Support\Users\RoleAdministration::authorize('central');
        return view('central.errors.show',compact('errorLog'));
    }
}
