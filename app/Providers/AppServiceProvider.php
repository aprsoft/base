<?php

namespace App\Providers;

use App\Models\Tenant\Document;
use App\Models\Tenant\ErrorLog;
use App\Models\Tenant\User;
use App\Policies\Tenant\DocumentPolicy;
use App\Policies\Tenant\ErrorLogPolicy;
use App\Policies\Tenant\PermissionPolicy;
use App\Policies\Tenant\ProfilePolicy;
use App\Policies\Tenant\RolePolicy;
use App\Policies\Tenant\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Conservar el tipo polimórfico empleado en las asignaciones existentes.
        \Illuminate\Database\Eloquent\Relations\Relation::morphMap(['App\\Models\\User' => User::class]);

        Gate::policy(\App\Models\Central\Tenant::class, \App\Policies\Central\TenantPolicy::class);
        Gate::policy(\App\Models\Central\User::class, \App\Policies\Central\UserPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Document::class, DocumentPolicy::class);
        Gate::policy(Role::class, RolePolicy::class);
        Gate::policy(Permission::class, PermissionPolicy::class);
        Gate::policy(ErrorLog::class, ErrorLogPolicy::class);

        // El perfil propio se autoriza mediante Gates con nombre.
        Gate::define('profile.view', [ProfilePolicy::class, 'view']);
        Gate::define('profile.update', [ProfilePolicy::class, 'update']);
        // Gate::define('profile.delete', [ProfilePolicy::class, 'delete']);
        Gate::define('profile.changePassword', [ProfilePolicy::class, 'changePassword']);

        Gate::before(function (\Illuminate\Contracts\Auth\Authenticatable $actor, string $ability, array $arguments = []): ?bool {
            if (! $actor instanceof User || tenant() === null) {
                return null;
            }

            $subject = $arguments[0] ?? null;

            // Estas acciones tienen restricciones que ni SuperAdmin puede omitir.
            if (str_starts_with($ability, 'profile.')) {
                return null;
            }

            $protectedModels = [
                User::class,
                Document::class,
                Role::class,
                Permission::class,
                ErrorLog::class,
            ];

            foreach ($protectedModels as $model) {
                if ($subject instanceof $model || $subject === $model) {
                    return null;
                }
            }

            // Acceso global para el resto de capacidades.
            return $actor->hasRole('SuperAdmin', 'tenant') ? true : null;
        });
    }
}
