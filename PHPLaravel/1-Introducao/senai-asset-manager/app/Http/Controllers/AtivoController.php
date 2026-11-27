<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AtivoController extends Controller
{
    /**
     * Método index() - Retorna a view com as métricas mokadas
     */
    public function index():View {
        $metricas = [
            "totalAtivos"   => 42,
            "emOperacao"    => 37,
            "emManutencao"  => 4,
            "parados"       => 1,
            "taxaEficiencia"=> 88,5
        ];

        return view("ativos.index", [
            "metricas" => $metricas,
            "titulo"    => "Painel Geral de Ativos Industriais"
        ]);
    }

    // método para retornar o status do servidor em um json
    public function status(): JsonResponse {
        return response()->json([
            "plataforma" => config("app.name"),
            "ambiente"  => config("app.env"),
            "version_php" => PHP_VERSION,
            "status" => "ONLINE",
            "timestamp" => now()->toIso8601String()
        ]);
    }

    public function setores(): JsonResponse
{
    $setores = [
        [
            'nome' => 'Usinagem',
            'quantidade_maquinas' => 15,
            'eficiencia_media' => 92.5
        ],
        [
            'nome' => 'Estamparia',
            'quantidade_maquinas' => 10,
            'eficiencia_media' => 87.3
        ],
        [
            'nome' => 'Montagem Robótica',
            'quantidade_maquinas' => 8,
            'eficiencia_media' => 96.8
        ]
    ];

    return response()->json($setores);
}

public function detalhar(string $codigo): JsonResponse
{
    $ativos = [
        'PAT-001' => ['tensao' => '220V', 'horas_uso' => 1200],
        'PAT-002' => ['tensao' => '380V', 'horas_uso' => 2500],
        'PAT-003' => ['tensao' => '440V', 'horas_uso' => 800],
    ];

    if (!preg_match('/^PAT-\d{3}$/', $codigo)) {
        return response()->json(['erro' => 'Código inválido.'], 400);
    }

    if (!isset($ativos[$codigo])) {
        return response()->json(['erro' => 'Ativo não encontrado.'], 404);
    }

    return response()->json(['codigo' => $codigo] + $ativos[$codigo]);
}

}
