<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PacienteSeeder::class,
            ProdutoServicoSeeder::class,
            AgendamentoSeeder::class,
        ]);
    }
}