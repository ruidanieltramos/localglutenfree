<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EstabelecimentoController;
use App\Http\Controllers\DistritoController;

// Página inicial da aplicação.
Route::get('/', function () {
    return view('inicio');
})->name('inicio');

// Lista todos os estabelecimentos e permite filtrar por distrito.
Route::get('/estabelecimentos', [EstabelecimentoController::class, 'index'])
    ->name('estabelecimentos.index');

// Apresenta a página individual de um estabelecimento.
Route::get('/estabelecimentos/{estabelecimento}', [EstabelecimentoController::class, 'show'])
    ->name('estabelecimentos.show');

// Lista todos os distritos.
Route::get('/distritos', [DistritoController::class, 'index'])
    ->name('distritos.index');

// Apresenta a página individual de um distrito.
Route::get('/distritos/{distrito}', [DistritoController::class, 'show'])
    ->name('distritos.show');

// Apresenta a página 404 para qualquer endereço desconhecido.
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
})->name('fallback');