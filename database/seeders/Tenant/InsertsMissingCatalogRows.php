<?php

namespace Database\Seeders\Tenant;

use Illuminate\Support\Facades\DB;

trait InsertsMissingCatalogRows
{
    protected function insertMissingRows(string $table, array $rows, array $identity, bool $uniqueIdentity = true): void
    {
        foreach ($rows as $row) {
            $existing = DB::table($table)->where('id', $row['id'])->first();

            if ($existing !== null) {
                foreach ($identity as $column) {
                    if ((string) $existing->{$column} !== (string) $row[$column]) {
                        throw new \LogicException("Identidad de catálogo incompatible en {$table}, ID {$row['id']}.");
                    }
                }
                continue;
            }

            // No duplicar una identidad natural bajo otro ID.
            if ($uniqueIdentity) {
                $same = DB::table($table);
                foreach ($identity as $column) {
                    $same->where($column, $row[$column]);
                }
                if ($same->exists()) {
                    throw new \LogicException("Identidad de catálogo duplicada en {$table}, ID {$row['id']}.");
                }
            }

            DB::table($table)->insert($row);
        }
    }

    protected function requireTenantContext(): void
    {
        if (tenant() === null) {
            throw new \LogicException('Este catálogo requiere un tenant activo.');
        }
    }
}
