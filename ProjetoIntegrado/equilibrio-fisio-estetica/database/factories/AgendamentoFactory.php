<?php

namespace Database\Factories;

use App\Models\Paciente;
use Illuminate\Database\Eloquent\Factories\Factory;

class AgendamentoFactory extends Factory
{
    public function definition(): array
    {
        $faker = fake('pt_BR');

        $horaInicio = $faker->randomElement([
            '08:00:00',
            '09:00:00',
            '10:00:00',
            '13:00:00',
            '14:00:00',
            '15:00:00',
        ]);

        $horaFim = date(
            'H:i:s',
            strtotime($horaInicio) + 3600
        );

        return [
            'paciente_id' => Paciente::factory(),
            'data' => $faker->dateTimeBetween('now', '+30 days')
                ->format('Y-m-d'),
            'hora_inicio' => $horaInicio,
            'hora_fim' => $horaFim,
            'status' => $faker->randomElement([
                'pendente',
                'confirmado',
                'concluido',
                'cancelado'
            ]),
            'valor_total' => 0,
            'observacoes' => $faker->optional()->sentence(),
        ];
    }
}