<?php

namespace App\Livewire\Central\Tenant;

use App\Models\Central\Tenant;
use App\Services\Central\Tenant\CreateTenantService;
use Illuminate\Support\Facades\Gate;
use DomainException;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Throwable;

class CreateTenant extends Component
{
    public string $tenantId = '';

    public function boot(): void
    {
        abort_unless(tenant() === null && auth('central')->check(), 403);
        Gate::forUser(auth('central')->user())->authorize('manage', Tenant::class);
    }

    public function save(CreateTenantService $createTenant)
    {
        Gate::forUser(auth('central')->user())->authorize('manage', Tenant::class);
        try {
            $this->tenantId = trim($this->tenantId);

            $validated = $this->validate([
                'tenantId' => [
                    'required',
                    'string',
                    'alpha_dash:ascii',
                    'max:20',
                ],
            ], [
                'tenantId.required' => 'Debes ingresar el ID del Tenant.',
                'tenantId.alpha_dash' => 'El ID solo puede contener letras, números, guiones y guiones bajos.',
                'tenantId.max' => 'El ID del Tenant no puede superar los 20 caracteres.',
            ]);

            $tenant = $createTenant->create(
                $validated['tenantId']
            );

            session()->flash(
                'status',
                sprintf(
                    'Tenant "%s" creado correctamente.',
                    $tenant->id
                )
            );

            return redirect()->route('central.tenants.index');
        } catch (ValidationException $exception) {
            /*
             * Política de SSR:
             * el error queda registrado en error_logs.
             *
             * Después relanzamos la excepción para que Livewire
             * conserve su error bag y muestre la validación.
             */
            report($exception);

            throw $exception;
        } catch (DomainException $exception) {
            report($exception);

            session()->flash(
                'error',
                $exception->getMessage()
            );

            return redirect()->route('central.tenants.create');
        } catch (QueryException $exception) {
            report($exception);

            session()->flash(
                'error',
                'Error de base de datos al crear la BD del tenant. Crear la BD de forma manual (verificar los prefijos por defecto de las nuevas BD, tenant_id y dominio), Tenancy montado en un servidor COMPARTIDO.'
            );

            return redirect()->route('central.tenants.create');
        } catch (Throwable $exception) {
            report($exception);

            session()->flash(
                'error',
                'Ocurrió un error inesperado al crear el tenant.'
            );

            return redirect()->route('central.tenants.create');
        }
    }

    public function render()
    {
        return view(
            'livewire.central.tenant.create-tenant'
        );
    }
}
