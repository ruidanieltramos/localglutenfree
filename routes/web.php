<?php

use Illuminate\Support\Facades\Route;

// Página inicial da aplicação
Route::get('/', function () {
    return view('inicio');
})->name('inicio');