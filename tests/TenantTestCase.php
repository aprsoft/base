<?php

namespace Tests;

use App\Models\Central\Tenant;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;
use RuntimeException;

abstract class TenantTestCase extends TestCase
{
    private string $testPath;
    private string $originalDatabasePath;
    private string $migrationBase;
    protected Tenant $firstTenant;

    protected function setUp(): void
    {
        parent::setUp();

        if (! app()->environment('testing')) {
            throw new RuntimeException('Las pruebas tenant requieren APP_ENV=testing.');
        }

        $this->originalDatabasePath = database_path();
        $this->migrationBase = $this->originalDatabasePath.'/migrations';
        $this->testPath = sys_get_temp_dir().'/base-tenancy-'.bin2hex(random_bytes(12));
        if (! mkdir($this->testPath, 0700)) {
            throw new RuntimeException('No se pudo crear el directorio de pruebas.');
        }

        app()->useDatabasePath($this->testPath);
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'database.connections.sqlite.url' => null,
            'tenancy.database.central_connection' => 'sqlite',
            'auth.passwords.central_users.connection' => 'sqlite',
            'tenancy.database.template_tenant_connection' => 'sqlite',
            'tenancy.database.prefix' => 'tenant_',
            'cache.default' => 'array',
            'session.driver' => 'array',
            'mail.default' => 'array',
            'queue.default' => 'sync',
        ]);
        DB::purge('sqlite');
        $this->runMigration('sqlite', $this->migrationBase);

        $this->firstTenant = $this->createTestTenant('first');
        tenancy()->initialize($this->firstTenant);
        URL::forceRootUrl('http://first.'.config('tenancy.central_domains')[0]);
    }

    protected function createTestTenant(string $id): Tenant
    {
        if (tenancy()->initialized) {
            tenancy()->end();
        }

        // Sin el pipeline de producción: se crean únicamente archivos SQLite dentro del directorio temporal.
        $tenant = Tenant::withoutEvents(fn () => Tenant::create(['id' => $id]));
        $tenant->domains()->create(['domain' => $id.'.'.config('tenancy.central_domains')[0]]);
        $path = $this->testPath.'/tenant_'.$id;
        if (! touch($path)) {
            throw new RuntimeException('No se pudo crear la BD de pruebas.');
        }
        tenancy()->initialize($tenant);
        try {
            if (DB::connection('tenant')->getDatabaseName() !== $path) {
                throw new RuntimeException('Conexión de pruebas inesperada.');
            }
            $this->runMigration('tenant', $this->migrationBase.'/tenant');
        } finally {
            tenancy()->end();
        }
        return $tenant;
    }

    private function runMigration(string $connection, string $path): void
    {
        if ($connection === 'sqlite' && DB::connection('sqlite')->getDatabaseName() !== ':memory:') {
            throw new RuntimeException('La base central de pruebas debe ser SQLite en memoria.');
        }
        $exit = Artisan::call('migrate', ['--database' => $connection, '--path' => [$path], '--realpath' => true, '--force' => true]);
        if ($exit !== 0) {
            throw new RuntimeException(Artisan::output());
        }
    }

    protected function tearDown(): void
    {
        if (isset($this->testPath)) {
            if (tenancy()->initialized) {
                tenancy()->end();
            }
            DB::purge('tenant');
            DB::purge('sqlite');
            app()->useDatabasePath($this->originalDatabasePath);
            File::deleteDirectory($this->testPath);
        }
        parent::tearDown();
    }
}
