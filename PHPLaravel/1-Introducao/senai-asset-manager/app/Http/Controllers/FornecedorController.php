<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class FornecedorController extends Controller
{
    /**
     * Lista os fornecedores cadastrados.
     */
    public function index(): JsonResponse
    {
        $fornecedores = [
            ['id' => 1, 'nome' => 'Metalúrgica São Paulo'],
            ['id' => 2, 'nome' => 'Indústria Tech'],
            ['id' => 3, 'nome' => 'Robótica Industrial'],
        ];

        return response()->json($fornecedores);
    }

    /**
     * Exibe os detalhes de um fornecedor.
     */
    public function show(int $fornecedor): JsonResponse
    {
        $dados = [
            1 => ['nome' => 'Metalúrgica São Paulo', 'setor' => 'Usinagem'],
            2 => ['nome' => 'Indústria Tech', 'setor' => 'Automação'],
            3 => ['nome' => 'Robótica Industrial', 'setor' => 'Robótica'],
        ];

        if (!isset($dados[$fornecedor])) {
            return response()->json(['erro' => 'Fornecedor não encontrado.'], 404);
        }

        return response()->json(['id' => $fornecedor] + $dados[$fornecedor]);
    }
}