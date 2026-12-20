<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Central\Tenant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Stancl\JobPipeline\JobPipeline;
use Stancl\Tenancy\Events;
use Stancl\Tenancy\Jobs;
use Stancl\Tenancy\Listeners;
use Stancl\Tenancy\Middleware;

class TenancyServiceProvider extends ServiceProvider
{
    // By default, no namespace is used to support the callable array syntax.
    public static string $controllerNamespace = '';

    public function events()
    {
        return [
            // Tenant events
            Events\CreatingTenant::class => [],
            Events\TenantCreated::class => [
                JobPipeline::make([
                    Jobs\CreateDatabase::class,
                    Jobs\MigrateDatabase::class,
                    Jobs\SeedDatabase::class,

                    // Your own jobs to prepare the tenant.
                    // Provision API keys, create S3 buckets, anything you want!

                ])->send(function (Events\TenantCreated $event) {
                    return $event->tenant;
                })->shouldBeQueued(false), // `false` by default, but you probably want to make this `true` for production.
            ],
            Events\SavingTenant::class => [],
            Events\TenantSaved::class => [],
            Events\UpdatingTenant::class => [],
            Events\TenantUpdated::class => [],
            Events\DeletingTenant::class => [],
            Events\TenantDeleted::class => [],

            // Domain events
            Events\CreatingDomain::class => [],
            Events\DomainCreated::class => [],
            Events\SavingDomain::class => [],
            Events\DomainSaved::class => [],
            Events\UpdatingDomain::class => [],
            Events\DomainUpdated::class => [],
            Events\DeletingDomain::class => [],
            Events\DomainDeleted::class => [],

            // Database events
            Events\DatabaseCreated::class => [],
            Events\DatabaseMigrated::class => [],
            Events\DatabaseSeeded::class => [],
            Events\DatabaseRolledBack::class => [],
            Events\DatabaseDeleted::class => [],

            // Tenancy events
            Events\InitializingTenancy::class => [],
            Events\TenancyInitialized::class => [
                Listeners\BootstrapTenancy::class,
            ],

            Events\EndingTenancy::class => [],
            Events\TenancyEnded::class => [
                Listeners\RevertToCentralContext::class,
            ],

            Events\BootstrappingTenancy::class => [],
            Events\TenancyBootstrapped::class => [
                function (Events\TenancyBootstrapped $event): void {
                    config(['permission.cache.key' => 'spatie.permission.cache.tenant.'.tenant('id')]);
                    app(\Spatie\Permission\PermissionRegistrar::class)->initializeCache();
                    $this->switchAuthenticationContext('tenant', 'tenant_users');
                },
            ],
            Events\RevertingToCentralContext::class => [],
            Events\RevertedToCentralContext::class => [
                function (): void {
                    config(['permission.cache.key' => 'spatie.permission.cache']);
                    app(\Spatie\Permission\PermissionRegistrar::class)->initializeCache();
                    $this->switchAuthenticationContext('central', 'central_users');
                },
            ],

            // Resource syncing
            Events\SyncedResourceSaved::class => [
                Listeners\UpdateSyncedResource::class,
            ],

            // Fired only when a synced resource is changed in a different DB than the origin DB (to avoid infinite loops)
            Events\SyncedResourceChangedInForeignDatabase::class => [],
        ];
    }

    public function register()
    {
        //
    }

    public function boot()
    {
        $this->bootEvents();
        $this->mapRoutes();

        // Suspender un tenant no elimina sus datos. La BD se elimina solo con forceDelete().
        Tenant::forceDeleting(function (Tenant $tenant): void {
            Jobs\DeleteDatabase::dispatchSync($tenant);
        });

        // La ruta de actualización de Livewire se usa tanto en Central como en Tenant.
        // Las cargas de archivos siguen siendo exclusivamente tenant.
        $tenantMiddleware = ['web', Middleware\InitializeTenancyByDomain::class,
            Middleware\PreventAccessFromCentralDomains::class, Middleware\ScopeSessions::class, 'auth:tenant'];

        \Livewire\Livewire::setUpdateRoute(fn ($handle, $path) => Route::post($path, $handle)->middleware([
            'web', 'universal', Middleware\InitializeTenancyByDomain::class,
            \App\Http\Middleware\ScopeLivewireSessions::class, 'auth',
        ]));
        \Livewire\Features\SupportFileUploads\FilePreviewController::$middleware = $tenantMiddleware;
        config(['livewire.temporary_file_upload.middleware' => array_merge($tenantMiddleware, ['throttle:60,1'])]);

        $this->makeTenancyMiddlewareHighestPriority();
    }

    private function switchAuthenticationContext(string $guard, string $broker): void
    {
        Auth::forgetGuards();
        app()->forgetInstance('auth.driver');
        Auth::shouldUse($guard);
        config(['auth.defaults.passwords' => $broker]);

        // Los brokers conservan su repositorio de tokens y la conexión resuelta.
        // Descartarlos al cambiar de BD evita reutilizar una conexión de otro tenant.
        app()->forgetInstance('auth.password');
        Password::clearResolvedInstance('auth.password');
    }

    protected function bootEvents()
    {
        foreach ($this->events() as $event => $listeners) {
            foreach ($listeners as $listener) {
                if ($listener instanceof JobPipeline) {
                    $listener = $listener->toListener();
                }

                Event::listen($event, $listener);
            }
        }
    }

    protected function mapRoutes()
    {
        $this->app->booted(function () {
            if (file_exists(base_path('routes/tenant/tenant.php'))) {
                Route::namespace(static::$controllerNamespace)
                    ->group(base_path('routes/tenant/tenant.php'));
            }
        });
    }

    protected function makeTenancyMiddlewareHighestPriority()
    {
        $tenancyMiddleware = [
            // Even higher priority than the initialization middleware
            Middleware\PreventAccessFromCentralDomains::class,

            Middleware\InitializeTenancyByDomain::class,
            Middleware\InitializeTenancyBySubdomain::class,
            Middleware\InitializeTenancyByDomainOrSubdomain::class,
            Middleware\InitializeTenancyByPath::class,
            Middleware\InitializeTenancyByRequestData::class,
        ];

        foreach (array_reverse($tenancyMiddleware) as $middleware) {
            $this->app[\Illuminate\Contracts\Http\Kernel::class]->prependToMiddlewarePriority($middleware);
        }
    }
}
