<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Stancl\Tenancy\Middleware\ScopeSessions;

class ScopeLivewireSessions extends ScopeSessions
{
    public function handle(Request $request, Closure $next)
    {
        $central = tenant() === null;

        // Livewire verifica posteriormente la firma de cada snapshot.
        // Aquí solo se rechaza un componente del contexto contrario.
        foreach ((array) $request->input('components', []) as $component) {
            $snapshot = is_array($component) && is_string($component['snapshot'] ?? null)
                ? json_decode($component['snapshot'], true)
                : null;
            $name = $snapshot['memo']['name'] ?? null;

            if (is_string($name)) {
                abort_if($central && str_starts_with($name, 'tenant.'), 403);
                abort_if(! $central && str_starts_with($name, 'central.'), 403);
            }
        }

        return $central ? $next($request) : parent::handle($request, $next);
    }
}
