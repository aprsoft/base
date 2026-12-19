<?php

namespace Database\Seeders\Tenant;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaxeSeeder extends Seeder
{
    public function run(): void
    {
        if (tenant() === null) {
            throw new \LogicException('Este seeder requiere un tenant activo.');
        }

        // Identificadores originales de BASE; no alterar los porcentajes existentes.
        $taxes = [
            ['id' => 1, 'name' => 'normal', 'porcentaje' => 19],
            ['id' => 2, 'name' => 'exento', 'porcentaje' => 1],
        ];

        DB::transaction(function () use ($taxes): void {
            foreach ($taxes as $tax) {
                $id = DB::table('taxes')->where('name', $tax['name'])->value('id');

                if ($id === null) {
                    DB::table('taxes')->insert($tax);
                } elseif ((int) $id !== $tax['id']) {
                    throw new \LogicException('El identificador del impuesto no coincide con el catálogo.');
                }
            }
        });
    }
}
