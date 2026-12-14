<?php

namespace App\Http\Controllers;

use App\Models\Estabelecimento;
use App\Models\Distrito;
use Illuminate\Http\Request;

class EstabelecimentoController extends Controller
{
    // Apresenta os Estabelecimentos e permite filtrar por Distrito
    public function index(Request $request)
    {
        // Procura os estabelecimentos e carrega os Distritos
        $query = Estabelecimento::with('distrito');

        // Se um Distrito for escolhido, são apresentados apenas os Estabelecimentos com esse mesmo Distrito
        if ($request->has('distrito') && $request->distrito != '') {
            $query->whereHas('distrito', function ($q) use ($request) {
                $q->where('slug', $request->distrito);
            });
        }

        // Apresenta os resultados por ordem alfabética
        $estabelecimentos = $query->orderBy('nome')->get();

        // Obtém os distritos para preencher as opções do filtro
        $distritos = Distrito::orderBy('nome')->get();

        return view('estabelecimentos.index', compact('estabelecimentos', 'distritos'));
    }

    // Apresenta os detalhes de um Estabelecimento
    public function show(Estabelecimento $estabelecimento)
    {
        $estabelecimento->load('distrito');

        return view('estabelecimentos.show', compact('estabelecimento'));
    }
}