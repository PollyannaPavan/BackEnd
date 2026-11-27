<?php

use App\Http\Controllers\AtivoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\FornecedorController;
use Illuminate\Support\Facades\Route;

// Dashboard principal
Route::get("/", [AtivoController::class, "index"])
    ->name("ativos.index");

// Status dos ativos
Route::get("/status", [AtivoController::class, "status"])
    ->name("ativos.status");

// Telemetria dos setores
Route::get("/setores", [AtivoController::class, "setores"])
    ->name("ativos.setores");

// Detalhamento de ativo
Route::get("/ativos/{codigo}", [AtivoController::class, "detalhar"])
    ->name("ativos.detalhar");

// Health Check
Route::get("/healthz", function () {
    return response()->json([
        "status" => "UP",
        "uptime_segundos" => defined("LARAVEL_START")
            ? round(microtime(true) - LARAVEL_START, 2)
            : 0,
        "memoria_mb" => round(memory_get_usage(true) / 1024 / 1024, 2)
    ]);
});

// Filtro de clientes por setor
Route::get("/clientes/setor/{setor?}", [ClienteController::class, "filtrarPorSetor"])
    ->name("clientes.setor")
    ->whereAlphaNumeric("setor");

// Origem da requisição do cliente
Route::get("/clientes/origem", [ClienteController::class, "origemRequisicao"])
    ->name("clientes.origem");

// Contratos por cliente e ano
Route::get(
    "/clientes/{cliente}/contratos/{ano}",
    [ClienteController::class, "contratosPorAno"]
)
    ->whereNumber("cliente")
    ->where("ano", "[0-9]{4}")
    ->name("clientes.contratos");

// Alteração parcial do status do cliente
Route::patch('/clientes/{id}/status', [ClienteController::class, 'alterarStatus'])
    ->whereNumber('id')
    ->name('clientes.status');
    
// CRUD de clientes com IDs numéricos
Route::resource("clientes", ClienteController::class)
    ->whereNumber("cliente");

// CRUD de produtos com IDs numéricos
Route::resource("produtos", ProdutoController::class)
    ->whereNumber("produto");

// Fornecedores somente para consulta
Route::resource("fornecedores", FornecedorController::class)
    ->only(["index", "show"]);

// Grupo de rotas administrativas
Route::prefix("admin")
    ->name("admin.")
    ->middleware("web")
    ->group(function () {
        Route::get("/auditoria/clientes", [ClienteController::class, "auditoriaClientes"])
            ->name("auditoria.clientes");
    });