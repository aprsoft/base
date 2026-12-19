<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureWebContext
{
    public function handle(Request $request, Closure $next): Response
    {
        $central = in_array($request->getHost(), config('tenancy.central_domains', []), true);

        // Una petición web de un tenant nunca debe utilizar la conexión central
        // por ausencia de middleware de identificación (incluidos endpoints Livewire).
        abort_unless($central === (tenant() === null), 404);

        if (! $central) {
            abort_unless(tenant()->domains()->where('domain', $request->getHost())->exists(), 404);
        }

        if (! $central && ! app()->environment('testing')) {
            abort_unless(config('session.driver') === 'database', 503, 'El tenant requiere sesiones en base de datos.');
            abort_unless(in_array(config('cache.default'), ['redis', 'memcached'], true), 503, 'El tenant requiere caché compatible con etiquetas.');
        }

        return $next($request);
    }
}
