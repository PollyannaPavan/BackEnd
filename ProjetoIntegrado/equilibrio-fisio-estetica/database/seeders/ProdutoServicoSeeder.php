<?php

namespace Database\Seeders;

use App\Models\ProdutoServico;
use Illuminate\Database\Seeder;

class ProdutoServicoSeeder extends Seeder
{
    public function run(): void
    {
        ProdutoServico::factory()->count(15)->create();
    }
}