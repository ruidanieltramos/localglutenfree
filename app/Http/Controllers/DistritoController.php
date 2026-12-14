<?php

namespace App\Http\Controllers;

use App\Models\Distrito;

class DistritoController extends Controller
{
    // Apresenta os Distritos por ordem alfabética
    public function index()
    {
        $distritos = Distrito::orderBy('nome')->get();

        return view('distritos.index', compact('distritos'));
    }

    // Apresenta um Distrito e os Estabelecimentos disponíveis
    public function show(Distrito $distrito)
    {
        $distrito->load('estabelecimentos');

        return view('distritos.show', compact('distrito'));
    }
}