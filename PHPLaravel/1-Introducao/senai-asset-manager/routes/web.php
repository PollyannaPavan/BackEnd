<?php

use App\Http\Controllers\AtivoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProdutoController;
use App\Models\Cliente;
use Illuminate\Support\Facades\Route;

// Rota Principal da Minha aplicação: Dashboard de Ativos Fabris
Route::get("/", [AtivoController::class, "index"])->name("ativos.index");

// Rota de Infraestrutura para exibir o status em um json
Route::get("/status", [AtivoController::class, "status"])->name("ativos.status");

// Rota de Clientes
Route::resource("clientes", ClienteController::class)->whereNumber("clientes");

// Rota Customizada para a busca por setor
Route::get("/clientes/setor/{setor?}", [ClienteController::class, "filtrarPorSetor"])
    ->name("clientes.setor")
    ->whereAlphaNumeric("setor");

Route::get('/setores', [AtivoController::class, 'setores'])
    ->name('ativos.setores');

Route::get('/ativos/{codigo}', [AtivoController::class, 'detalhar'])
    ->name('ativos.detalhar');

// Rota de Produtos
Route::resource("produtos", ProdutoController::class)->whereNumber("produtos");

Route::get('/healthz', function () {
    return response()->json([
        'status' => 'UP',
        'uptime_segundos' => defined('LARAVEL_START')
            ? round(microtime(true) - LARAVEL_START, 2)
            : 0,
        'memoria_mb' => round(memory_get_usage(true) / 1024 / 1024, 2)
    ]);
});