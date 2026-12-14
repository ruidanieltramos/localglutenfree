<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EstabelecimentoController;
use App\Http\Controllers\DistritoController;

// Página Inicial
Route::get('/', function () {
    return view('inicio');
})->name('inicio');

// Lista de Estabelecimentos e Filtro por Distrito
Route::get('/estabelecimentos', [EstabelecimentoController::class, 'index'])
    ->name('estabelecimentos.index');

// Detalhes de um Estabelecimento
Route::get('/estabelecimentos/{estabelecimento}', [EstabelecimentoController::class, 'show'])
    ->name('estabelecimentos.show');

// Lista de Distritos
Route::get('/distritos', [DistritoController::class, 'index'])
    ->name('distritos.index');

// Mostra todos os Estabelecimentos de um Distrito
Route::get('/distritos/{distrito}', [DistritoController::class, 'show'])
    ->name('distritos.show');

// Se o endereço não existir, apresenta a página Erro 404
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
})->name('fallback');