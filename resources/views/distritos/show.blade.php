@extends('layouts.app')

@section('titulo', $distrito->nome)

@section('conteudo')

    {{-- Navegação entre Distritos e Distrito selecionado --}}
    <div class="caminho-distritos">

        <a href="{{ route('distritos.index') }}" class="botao-caminho">
            Distritos
        </a>

        <span class="separador-caminho">›</span>

        <span class="distrito-atual">
            {{ $distrito->nome }}
        </span>

    </div>

    {{-- Apresenta os Estabelecimentos numa grelha de cartões --}}
    <div class="grelha-estabelecimentos">

        @forelse ($distrito->estabelecimentos->sortBy('nome') as $estabelecimento)

            <x-estabelecimento-card
                :estabelecimento="$estabelecimento"
                :mostrar-distrito="false"
            />

        @empty

            <p>Não existem estabelecimentos registados neste distrito.</p>

        @endforelse

    </div>

@endsection