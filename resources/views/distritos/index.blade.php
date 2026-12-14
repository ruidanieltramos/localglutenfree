@extends('layouts.app')

@section('titulo', 'Distritos')

@section('conteudo')

    {{-- Utiliza o componente reutilizável para apresentar os Distritos --}}
    <x-caixa-conteudo
        titulo="Distritos"
        classe-titulo="titulo-estabelecimentos"
    >

        {{-- Apresenta todos os Distritos registados --}}
        <div class="grelha-estabelecimentos">

            @forelse ($distritos as $distrito)

                <article class="cartao-estabelecimento">

                    <div class="topo-cartao">

                        <h3>{{ $distrito->nome }}</h3>

                        <a class="botao-detalhes"
                           href="{{ route('distritos.show', $distrito) }}">
                            Ver Estabelecimentos
                        </a>

                    </div>

                </article>

            @empty

                <p>Não existem distritos registados.</p>

            @endforelse

        </div>

    </x-caixa-conteudo>

@endsection