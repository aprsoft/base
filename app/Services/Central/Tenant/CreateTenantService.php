<?php

namespace App\Services\Central\Tenant;

use App\Models\Central\Tenant;
use DomainException;
use RuntimeException;

class CreateTenantService
{
    public function create(string $tenantId): Tenant
    {
        $tenantId = trim($tenantId);

        if (! in_array(config('cache.default'), (app()->environment('testing') ? ['redis', 'memcached', 'array'] : ['redis', 'memcached']), true)) {
            throw new DomainException('Configura Redis como almacén de caché antes de aprovisionar tenants.');
        }

        if (strtolower($tenantId) === 'admin') {
            throw new DomainException('El identificador admin está reservado.');
        }

        /*
         * Tenant usa SoftDeletes.
         *
         * También comprobamos registros suspendidos/eliminados
         * lógicamente para impedir reutilizar un ID existente.
         */
        if (
            Tenant::withTrashed()
                ->where('id', $tenantId)
                ->exists()
        ) {
            throw new DomainException(
                "El Tenant con ID '{$tenantId}' ya existe."
            );
        }

        $centralDomains = config('tenancy.central_domains');

        if (
            ! is_array($centralDomains)
            || empty($centralDomains)
            || ! isset($centralDomains[0])
            || ! is_string($centralDomains[0])
            || $centralDomains[0] === ''
        ) {
            throw new RuntimeException(
                'No hay dominios centrales configurados.'
            );
        }

        /*
         * IMPORTANTE:
         * Tenant::create() dispara TenantCreated.
         *
         * En SSR este evento ejecuta sincrónicamente:
         * CreateDatabase
         * MigrateDatabase
         * SeedDatabase
         */
        $domain = strtolower($tenantId.'.'.$centralDomains[0]);

        if (in_array($domain, $centralDomains, true) || \Stancl\Tenancy\Database\Models\Domain::query()->where('domain', $domain)->exists()) {
            throw new DomainException('El dominio ya está registrado o reservado.');
        }

        $tenant = Tenant::create([
            'id' => $tenantId,
        ]);

        $tenant->domains()->create([
            'domain' => $domain,
        ]);

        return $tenant;
    }
}
