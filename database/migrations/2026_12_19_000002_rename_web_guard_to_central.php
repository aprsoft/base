<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        $this->renameGuard('web', 'central');
    }

    public function down(): void
    {
        $this->renameGuard('central', 'web');
    }

    private function renameGuard(string $from, string $to): void
    {
        if (tenant() !== null) {
            throw new LogicException('Esta migración requiere el contexto central.');
        }

        $connection = DB::connection(config('tenancy.database.central_connection'));
        $tables = config('permission.table_names');

        $connection->transaction(function () use ($connection, $tables, $from, $to): void {
            foreach ([$tables['roles'], $tables['permissions']] as $table) {
                // No fusionar registros ni perder asignaciones si hay nombres duplicados.
                $collision = $connection->table($table.' as legacy')
                    ->join($table.' as target', 'legacy.name', '=', 'target.name')
                    ->where('legacy.guard_name', $from)
                    ->where('target.guard_name', $to)
                    ->exists();

                if ($collision) {
                    throw new RuntimeException("Conflicto de guards en {$table}: {$from} y {$to}. Revisar antes de migrar.");
                }
            }

            // Se mantienen IDs y todas las relaciones de Spatie.
            foreach ([$tables['roles'], $tables['permissions']] as $table) {
                $connection->table($table)
                    ->where('guard_name', $from)
                    ->update(['guard_name' => $to]);
            }
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
