<?php

namespace App\Http\Controllers;

use App\Models\Distrito;

class DistritoController extends Controller
{
    // Apresenta a lista de distritos.
    public function index()
    {
        // Obtém todos os distritos por ordem alfabética.
        $distritos = Distrito::orderBy('nome')->get();

        // Envia os distritos para a página de listagem.
        return view('distritos.index', compact('distritos'));
    }

    // Apresenta a página individual de um distrito.
    public function show(Distrito $distrito)
    {
        // Carrega os estabelecimentos associados ao distrito.
        $distrito->load('estabelecimentos');

        // Envia o distrito para a respetiva página.
        return view('distritos.show', compact('distrito'));
    }
}