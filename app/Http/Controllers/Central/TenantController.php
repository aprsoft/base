<?php

namespace App\Http\Controllers\Central;

use App\Models\Central\Tenant;
use App\Models\Tenant\User as TenantUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rules\Password;
use Stancl\Tenancy\Database\Models\Domain;

class TenantController
{
    public function index()
    {
        Gate::authorize('viewAny', Tenant::class);
        return view('central.tenants', ['tenants' => Tenant::withTrashed()->with('domains')->orderBy('id')->paginate(20)]);
    }

    public function store(Request $request)
    {
        Gate::authorize('manage', Tenant::class);

        $data = $request->validate([
            'id' => ['required','string','max:40','regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/','unique:tenants,id'],
            'name' => 'required|string|max:150',
            'admin_name' => 'required|string|max:150',
            'admin_email' => 'required|email|max:255',
            'password' => ['required','confirmed',Password::min(12)],
        ]);

        if (! in_array(config('cache.default'), (app()->environment('testing') ? ['redis', 'memcached', 'array'] : ['redis', 'memcached']), true)) {
            return back()->withErrors(['id' => 'Configura Redis como almacén de caché antes de aprovisionar tenants.']);
        }

        $domain = $data['id'].'.'.config('tenancy.central_domains')[0];
        if (Domain::query()->where('domain', $domain)->exists()) {
            return back()->withErrors(['id' => 'El dominio ya está registrado.']);
        }

        // El dominio se publica solo después de crear la BD, migrarla y crear su administrador.
        $tenant = Tenant::create(['id' => $data['id'], 'name' => $data['name']]);
        $tenant->run(function () use ($data) {
            TenantUser::create(['name' => $data['admin_name'], 'email' => $data['admin_email'], 'password' => $data['password']])
                ->assignRole('SuperAdmin');
        });
        $tenant->domains()->create(['domain' => $domain]);

        return redirect()->route('central.dashboard')->with('status', 'Tenant creado.');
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
        // Exclusivamente tenants previamente suspendidos.
        Tenant::onlyTrashed()->findOrFail($tenant)->forceDelete();
        return back()->with('status', 'Tenant eliminado definitivamente.');
    }
}
