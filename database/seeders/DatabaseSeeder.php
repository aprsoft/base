<?php

namespace Database\Seeders;

use Database\Seeders\Central\CentralDatabaseSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (tenant() !== null) {
            throw new \LogicException('DatabaseSeeder requiere el contexto central.');
        }

        $this->call(CentralDatabaseSeeder::class);
    }
}
