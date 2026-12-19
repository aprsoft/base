<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\ErrorLog;
use Illuminate\Support\Facades\Gate;

class ErrorController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', ErrorLog::class);
        return view('tenant.errors.index');
    }


    public function show(int $id)
    {
        

        $record = ErrorLog::findOrFail($id);

        Gate::authorize('view', $record);

        return view('tenant.errors.show', ['errorLog' => $record]);
    }
}