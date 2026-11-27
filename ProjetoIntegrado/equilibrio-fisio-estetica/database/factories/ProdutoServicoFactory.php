<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProdutoServicoFactory extends Factory
{
    public function definition(): array
    {
        $faker = fake('pt_BR');

        $tipo = $faker->randomElement([
            'servico',
            'produto'
        ]);

        return [
            'nome' => $tipo === 'servico'
                ? $faker->randomElement([
                    'Fisioterapia',
                    'Drenagem linfática',
                    'Massagem terapêutica',
                    'Limpeza de pele',
                    'Radiofrequência'
                ])
                : $faker->randomElement([
                    'Creme hidratante',
                    'Gel massageador',
                    'Faixa elástica',
                    'Protetor solar',
                    'Óleo corporal'
                ]),

            'descricao' => $faker->sentence(),
            'tipo' => $tipo,
            'categoria' => $tipo === 'servico'
                ? 'Fisioterapia e Estética'
                : 'Produtos auxiliares',
            'preco' => $faker->randomFloat(2, 30, 300),
            'status' => 'ativo',
            'duracao' => $tipo === 'servico'
                ? $faker->randomElement([30, 45, 60])
                : null,
            'quantidade_estoque' => $tipo === 'produto'
                ? $faker->numberBetween(1, 50)
                : null,
        ];
    }
}