<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PacienteFactory extends Factory
{
    public function definition(): array
    {
        $faker = fake('pt_BR');

        return [
            'nome' => $faker->name(),
            'cpf' => $faker->unique()->numerify('###.###.###-##'),
            'telefone' => $faker->phoneNumber(),
            'queixa_principal' => $faker->sentence(),
            'convenio' => $faker->randomElement([
                'Particular',
                'Unimed',
                'Bradesco Saúde',
                'Amil',
                null
            ]),
        ];
    }
}