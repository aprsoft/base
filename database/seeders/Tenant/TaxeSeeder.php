<?php

namespace Database\Seeders\Tenant;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaxeSeeder extends Seeder
{
    use InsertsMissingCatalogRows;

    public function run(): void
    {
        $this->requireTenantContext();

        // Identificadores originales de BASE; no alterar los porcentajes existentes.
        DB::transaction(fn () => $this->insertMissingRows('taxes', [
            ['id' => 1, 'name' => 'normal', 'porcentaje' => 19],
            ['id' => 2, 'name' => 'exento', 'porcentaje' => 1],
        ], ['name']));
    }
}
