@extends('layouts.app')

@section('titulo', 'Estabelecimentos')

@section('conteudo')

    <h2 class="titulo-estabelecimentos">Estabelecimentos</h2>

    {{-- Formulário para filtrar os estabelecimentos por distrito --}}
    <form method="GET" action="{{ route('estabelecimentos.index') }}" class="filtro-estabelecimentos">

        <select name="distrito" id="distrito">
            <option value="">Todos</option>

            @foreach ($distritos as $distrito)
                <option value="{{ $distrito->slug }}"
                    {{ request('distrito') == $distrito->slug ? 'selected' : '' }}>
                    {{ $distrito->nome }}
                </option>
            @endforeach
        </select>

        <button type="submit">Aplicar Filtro</button>

    </form>

    {{-- Apresenta os estabelecimentos numa grelha de cartões --}}
    <div class="grelha-estabelecimentos">

        @forelse ($estabelecimentos as $estabelecimento)

            <x-estabelecimento-card :estabelecimento="$estabelecimento" />

        @empty

            <p>Não foram encontrados estabelecimentos para este distrito.</p>

        @endforelse

    </div>

@endsection