<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EstabelecimentoController;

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