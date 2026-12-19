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

        return $next($request);
    }
}
