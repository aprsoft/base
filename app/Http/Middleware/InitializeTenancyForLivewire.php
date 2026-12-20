<?php

namespace App\Http\Middleware;

use Closure;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;

class InitializeTenancyForLivewire extends InitializeTenancyByDomain
{
    public function handle($request, Closure $next)
    {
        // En Central no existe un tenant asociado al dominio.
        if (in_array($request->getHost(), config('tenancy.central_domains', []), true)) {
            return $next($request);
        }

        // Cualquier otro dominio debe identificar un tenant válido.
        return parent::handle($request, $next);
    }
}
