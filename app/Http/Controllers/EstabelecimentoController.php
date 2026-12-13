<?php

namespace App\Http\Controllers;

use App\Models\Estabelecimento;
use App\Models\Distrito;
use Illuminate\Http\Request;

class EstabelecimentoController extends Controller
{
    // Apresenta a lista de estabelecimentos.
    public function index(Request $request)
    {
        // Começa por procurar todos os estabelecimentos.
        $query = Estabelecimento::with('distrito');

        // Se foi selecionado um distrito, filtra os resultados pelo respetivo slug.
        if ($request->has('distrito') && $request->distrito != '') {
            $query->whereHas('distrito', function ($q) use ($request) {
                $q->where('slug', $request->distrito);
            });
        }

        // Obtém os estabelecimentos por ordem alfabética.
        $estabelecimentos = $query->orderBy('nome')->get();

        // Obtém os distritos para apresentar no filtro.
        $distritos = Distrito::orderBy('nome')->get();

        // Envia os dados para a página de listagem.
        return view('estabelecimentos.index', compact('estabelecimentos', 'distritos'));
    }

    // Apresenta a página individual de um estabelecimento.
    public function show(Estabelecimento $estabelecimento)
    {
        // Carrega também os dados do distrito associado.
        $estabelecimento->load('distrito');

        // Envia o estabelecimento para a respetiva página.
        return view('estabelecimentos.show', compact('estabelecimento'));
    }
}