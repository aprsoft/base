<?php

namespace App\Livewire\Central\Tenant;

use App\Models\Central\Tenant;
use App\Services\Central\Tenant\UpdateTenantService;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Stancl\Tenancy\Database\Models\Domain;
use Stancl\Tenancy\Exceptions\DomainOccupiedByOtherTenantException;
use Throwable;
use DomainException;
use Livewire\Component;
use Livewire\Attributes\Locked;
use Illuminate\Support\Facades\Gate;

class EditTenant extends Component
{
   
    #[Locked]
    public string $tenantId = '';

    #[Locked]
    public ?int $domainId = null;

    public string $domain = '';

    public function boot(): void
    {
        abort_unless(tenant() === null && auth('central')->check(), 403);
        Gate::forUser(auth('central')->user())->authorize('manage', Tenant::class);
    }

    public function mount(string $tenantId): void
    { 
        $tenant = Tenant::query()
            ->with('domains')
            ->findOrFail($tenantId);

        $tenantDomain = $tenant->domains->first();

        $this->tenantId = $tenant->id;
        $this->domainId = $tenantDomain?->id;
        $this->domain = $tenantDomain?->domain ?? '';
    }

    public function update(UpdateTenantService $updateTenant)
    {
        Gate::forUser(auth('central')->user())->authorize('manage', Tenant::class);
        try {
            $this->domain = strtolower(trim($this->domain));

            /*
             * La tabla domains tiene UNIQUE(domain).
             *
             * Al editar ignoramos el dominio actualmente
             * perteneciente al tenant.
             */
            $uniqueDomain = Rule::unique(
                Domain::class,
                'domain'
            );

            if ($this->domainId !== null) {
                $uniqueDomain->ignore($this->domainId);
            }

            $validated = $this->validate([
                'domain' => [
                    'required',
                    'string',
                    'max:255',
                    'regex:/^(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?$/',
                    $uniqueDomain,
                ],
            ], [
                'domain.required' => 'Debes ingresar el dominio.',
                'domain.unique' => 'El dominio ya está asignado a otro tenant.',
                'domain.max' => 'El dominio no puede superar los 255 caracteres.',
            ]);

            $domain = $updateTenant->updateDomain(
                $this->tenantId,
                $validated['domain']
            );

            session()->flash(
                'status',
                sprintf(
                    'El Tenant "%s" fue actualizado correctamente. Dominio: %s',
                    $this->tenantId,
                    $domain
                )
            );

            return redirect()->route(
                'central.tenants.show',
                [
                    'tenant' => $this->tenantId,
                ]
            );
        } catch (ValidationException $exception) {
            report($exception);

            /*
             * Relanzamos para conservar el ErrorBag
             * normal de Livewire.
             */
            throw $exception;
        } catch (DomainOccupiedByOtherTenantException $exception) {
            report($exception);

            session()->flash(
                'error',
                'El dominio indicado ya está asignado a otro tenant.'
            );

            return redirect()->route(
                'central.tenants.edit',
                [
                    'tenant' => $this->tenantId,
                ]
            );
        } catch (DomainException $exception) {
            report($exception);

            session()->flash(
                'error',
                $exception->getMessage()
            );

            return redirect()->route(
                'central.tenants.edit',
                [
                    'tenant' => $this->tenantId,
                ]
            );
        } catch (QueryException $exception) {
            report($exception);

            session()->flash(
                'error',
                'Ocurrió un error de base de datos al actualizar el tenant.'
            );

            return redirect()->route(
                'central.tenants.edit',
                [
                    'tenant' => $this->tenantId,
                ]
            );
        } catch (Throwable $exception) {
            report($exception);

            session()->flash(
                'error',
                'Ocurrió un error inesperado al actualizar el tenant.'
            );

            return redirect()->route(
                'central.tenants.edit',
                [
                    'tenant' => $this->tenantId,
                ]
            );
        }
    }

    public function render()
    {
        return view(
            'livewire.central.tenant.edit-tenant'
        );
    }
}
