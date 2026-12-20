<?php

namespace App\Http\Controllers\Central;

use App\Models\Central\Tenant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TenantController
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Tenant::class);
        $status = $request->route('status');

        return view('central.tenants.index', compact('status'));
    }

    public function create(): View
    {
        Gate::authorize('manage', Tenant::class);

        return view('central.tenants.create');
    }

    public function show(Tenant $tenant): View
    {
        Gate::authorize('viewAny', Tenant::class);
        $tenant->load('domains');

        return view('central.tenants.show', compact('tenant'));
    }

    public function edit(Tenant $tenant): View
    {
        Gate::authorize('manage', Tenant::class);
        $tenant->load('domains');

        return view('central.tenants.edit', compact('tenant'));
    }

    public function suspend(string $tenant)
    {
        Gate::authorize('manage', Tenant::class);
        Tenant::query()->findOrFail($tenant)->delete();
        return back()->with('status', 'Tenant suspendido. Sus datos se conservan.');
    }

    public function restore(string $tenant)
    {
        Gate::authorize('manage', Tenant::class);
        Tenant::onlyTrashed()->findOrFail($tenant)->restore();
        return back()->with('status', 'Tenant restaurado.');
    }

    public function destroy(Request $request, string $tenant)
    {
        Gate::authorize('forceDelete', Tenant::class);
        $request->validate(['confirmation' => ['required', 'string', 'in:'.$tenant]]);
        Tenant::onlyTrashed()->findOrFail($tenant)->forceDelete();
        return back()->with('status', 'Tenant eliminado definitivamente.');
    }
}
